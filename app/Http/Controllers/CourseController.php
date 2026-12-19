<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class CourseController extends Controller
{
    private const VOUCHERS = [
        'ALFUADI100' => ['percent' => 100, 'label' => 'Diskon 100%'],
        'BERKAH50' => ['percent' => 50, 'label' => 'Diskon 50%'],
        'ALFUADI25' => ['percent' => 25, 'label' => 'Diskon 25%'],
        'HEMAT20' => ['percent' => 20, 'label' => 'Diskon 20%'],
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courses = Course::where('status', 'published')
            ->with(['mentor', 'category'])
            ->withCount('enrollments', 'reviews')
            ->withAvg('reviews', 'rating')
            ->when($request->search, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->when($request->category, fn($q, $category) => $q->where('category_id', 'like', "%{$category}%"))
            ->when($request->price == 'free', fn($q) => $q->where('price', 0))
            ->when($request->price == 'paid', fn($q) => $q->where('price', '>', 0))
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('pages.course.index', compact('courses', 'categories'));
    }

    public function indexEnrolled(Request $request)
    {
        $user = auth()->user();

        $enrolledCourses = Course::whereHas('enrollments', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->withCount(['lessons', 'lessons as completed_lessons_count' => function ($query) use ($user) {
                $query->whereHas('progresses', function ($progressQuery) use ($user) {
                    $progressQuery->where('user_id', $user->id);
                });
            }])
            ->with(['mentor', 'category', 'lessons'])
            ->withCount('enrollments', 'reviews')
            ->withAvg('reviews', 'rating')
            ->when($request->search, fn($q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->when($request->category, fn($q, $category) => $q->where('category_id', 'like', "%{$category}%"))
            ->latest()
            ->paginate(12);

        $enrolledCourses->getCollection()->each(function ($course) {
            $course->progress_percentage = $course->lessons_count > 0
                ? (int) round(($course->completed_lessons_count / $course->lessons_count) * 100)
                : 0;
        });

        $categories = Category::all();
        $type_menu = 'enrollment';

        return view('pages.course.enrollment', compact('enrolledCourses', 'categories', 'type_menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        $course->load(['mentor', 'category', 'lessons', 'reviews.user']);
        $course->loadCount('enrollments', 'reviews');
        $course->loadAvg('reviews', 'rating');

        // $isEnrolled = auth()->check() ? auth()->user()->isEnrolled($course) : false;

        return view('pages.course.show', compact('course'));
    }

    /**
     * Show checkout page for the specified course.
     */
    public function checkout(Course $course)
    {
        $course->load(['mentor', 'category', 'lessons']);

        if (auth()->check() && auth()->user()->isEnrolled($course)) {
            return redirect()->route('learn', $course->slug)->with('info', 'Anda sudah terdaftar di kelas ini.');
        }

        return view('pages.course.checkout', [
            'course' => $course,
            'vouchers' => self::VOUCHERS,
        ]);
    }

    /**
     * Process course checkout (100% free bypass or Midtrans Snap).
     */
    public function processCheckout(Request $request, Course $course)
    {
        $request->validate([
            'whatsapp' => 'required|string|max:30',
            'voucher_code' => 'nullable|string|max:50',
        ]);

        if (!auth()->check()) {
            return redirect()->route('login', [
                'redirect' => route('courses.checkout', ['course' => $course->slug], false),
            ])->with('info', 'Silakan login terlebih dahulu untuk melanjutkan pendaftaran.');
        }

        $user = auth()->user();
        if ($user->isEnrolled($course)) {
            return redirect()->route('learn', $course->slug)
                ->with('info', 'Anda sudah terdaftar di kelas ini.');
        }

        $voucherCode = strtoupper(trim((string) $request->input('voucher_code', '')));

        if ($voucherCode !== '' && !array_key_exists($voucherCode, self::VOUCHERS)) {
            return back()->withErrors(['voucher_code' => 'Kode voucher tidak valid.'])->withInput();
        }

        $discountPercent = $voucherCode === '' ? 0 : self::VOUCHERS[$voucherCode]['percent'];
        $basePrice = (int) $course->price;
        $discountAmount = intdiv($basePrice * $discountPercent, 100);
        $totalAmount = max(0, $basePrice - $discountAmount);
        $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(8));
        $buyerPhone = $request->string('whatsapp')->trim()->value();

        // 1. JIKA DISKON 100% ATAU KURSUS GRATIS (Langsung Lunas & Terdaftar)
        if ($course->isFree() || $totalAmount <= 0) {
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'invoice_code' => $invoiceNumber,
                'base_price' => $basePrice,
                'discount_amount' => $discountAmount,
                'discount_percent' => $discountPercent,
                'voucher_code' => $voucherCode ?: null,
                'unique_code' => 0,
                'total_amount' => 0,
                'payment_method' => 'free_voucher',
                'buyer_name' => $user->name,
                'buyer_email' => $user->email,
                'buyer_phone' => $buyerPhone,
                'status' => 'paid',
                'paid_at' => now(),
                'notes' => 'Pendaftaran gratis via voucher / kursus cuma-cuma.',
            ]);

            $transaction->markAsPaid();

            return redirect()->route('enrollments')->with('success', 'Selamat! Pendaftaran Anda di kelas ' . $course->title . ' berhasil secara gratis.');
        }

        $serverKey = config('services.midtrans.server_key');
        $clientKey = config('services.midtrans.client_key');
        $isProduction = (bool) config('services.midtrans.is_production');

        if (!$serverKey || !$clientKey) {
            Log::error('Midtrans checkout requested without configured API keys.', [
                'course_id' => $course->id,
            ]);

            return back()->withErrors([
                'payment' => 'Pembayaran online belum dikonfigurasi. Silakan hubungi administrator.',
            ])->withInput();
        }

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'invoice_code' => $invoiceNumber,
            'base_price' => $basePrice,
            'discount_amount' => $discountAmount,
            'discount_percent' => $discountPercent,
            'voucher_code' => $voucherCode ?: null,
            'unique_code' => 0,
            'total_amount' => $totalAmount,
            'payment_method' => 'midtrans_snap',
            'buyer_name' => $user->name,
            'buyer_email' => $user->email,
            'buyer_phone' => $buyerPhone,
            'status' => 'pending',
            'notes' => 'Menunggu pembayaran melalui Midtrans Snap.',
        ]);

        MidtransConfig::$serverKey = $serverKey;
        MidtransConfig::$clientKey = $clientKey;
        MidtransConfig::$isProduction = $isProduction;
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;

        try {
            $transaction->update([
                'snap_token' => Snap::getSnapToken([
                    'transaction_details' => [
                        'order_id' => $transaction->invoice_code,
                        'gross_amount' => $totalAmount,
                    ],
                    'item_details' => [[
                        'id' => 'COURSE-' . $course->id,
                        'price' => $totalAmount,
                        'quantity' => 1,
                        'name' => Str::limit($course->title, 50, ''),
                    ]],
                    'customer_details' => [
                        'first_name' => Str::limit($user->name, 50, ''),
                        'email' => $user->email,
                        'phone' => $buyerPhone,
                    ],
                ]),
            ]);
        } catch (\Exception $exception) {
            Log::error('Failed to create a Midtrans Snap token.', [
                'transaction_id' => $transaction->id,
                'exception' => $exception,
            ]);

            return back()->withErrors([
                'payment' => 'Pembayaran belum dapat dimulai. Silakan coba lagi atau hubungi administrator.',
            ])->withInput();
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Pesanan dibuat. Lanjutkan pembayaran sesuai nominal dibawah.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
