@extends('layouts.app')

@section('title', 'Checkout Kursus - ' . ($course->title ?? 'Al-Fuadi'))

@push('style')
    <style>
        /* Styling Checkout Modern Al-Fuadi */
        :root {
            --checkout-primary: #138a84;
            --checkout-primary-dark: #0d6561;
            --checkout-primary-light: #2dd4bf;
            --checkout-primary-soft: rgba(19, 138, 132, 0.08);
            --checkout-card-bg: #ffffff;
            --checkout-card-border: #e6edf0;
            --checkout-text-main: #1e293b;
            --checkout-text-muted: #64748b;
            --checkout-badge-bg: #ecfdf5;
            --checkout-badge-text: #065f46;
        }

        html[data-theme="dark"] {
            --checkout-card-bg: #0d191e;
            --checkout-card-border: #1f4d49;
            --checkout-text-main: #f1f5f9;
            --checkout-text-muted: #94a3b8;
            --checkout-badge-bg: rgba(45, 212, 191, 0.15);
            --checkout-badge-text: #5eead4;
            --checkout-primary-soft: rgba(45, 212, 191, 0.08);
        }

        .checkout-card {
            background-color: var(--checkout-card-bg);
            border: 1px solid var(--checkout-card-border);
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: all 0.25s ease;
            margin-bottom: 24px;
            overflow: hidden;
        }

        html[data-theme="dark"] .checkout-card {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }

        .checkout-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--checkout-card-border);
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .checkout-card-header h5 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            color: var(--checkout-text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkout-card-header h5 i {
            color: var(--checkout-primary);
        }

        .checkout-card-body {
            padding: 24px;
        }

        /* Notice Banner Digital Product */
        .digital-product-notice {
            background: linear-gradient(135deg, rgba(19, 138, 132, 0.1) 0%, rgba(45, 212, 191, 0.05) 100%);
            border: 1px solid rgba(19, 138, 132, 0.25);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .digital-product-notice .icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--checkout-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .digital-product-notice .notice-title {
            font-weight: 700;
            color: var(--checkout-text-main);
            margin-bottom: 2px;
            font-size: 0.95rem;
        }

        .digital-product-notice .notice-desc {
            color: var(--checkout-text-muted);
            font-size: 0.85rem;
            margin: 0;
        }

        /* Bank Selection Card */
        .bank-option-card {
            border: 1px solid var(--checkout-card-border);
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            background: var(--checkout-card-bg);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bank-option-card:hover {
            border-color: var(--checkout-primary);
            transform: translateY(-1px);
        }

        .bank-option-card.selected {
            border-color: var(--checkout-primary);
            background: var(--checkout-primary-soft);
        }

        .bank-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .bank-info .bank-badge img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .bank-badge {
            font-weight: 800;
            font-size: 0.85rem;
            padding: 2px 4px;
            border-radius: 8px;
            color: #0f172a;
            letter-spacing: 0.5px;
            min-width: 65px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 30px;
        }

        #modalBankNameBadge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 32px;
            padding: 0;
            background: transparent !important;
            border: 0 !important;
            overflow: hidden;
            line-height: 1;
            vertical-align: middle;
        }

        #modalBankNameBadge img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        html[data-theme="dark"] .bank-badge {
            background: #1e293b;
            color: #f8fafc;
        }

        .bank-details .bank-name {
            font-weight: 700;
            font-size: 0.92rem;
            color: var(--checkout-text-main);
            margin-bottom: 2px;
        }

        /* Course Summary Card */
        .course-summary-box {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            padding-bottom: 18px;
            border-bottom: 1px dashed var(--checkout-card-border);
            margin-bottom: 18px;
        }

        .course-summary-thumb {
            width: 88px;
            height: 64px;
            border-radius: 8px;
            object-fit: cover;
            background-color: #cbd5e1;
            flex-shrink: 0;
        }

        .course-summary-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: var(--checkout-text-main);
            margin-bottom: 4px;
            line-height: 1.35;
        }

        .course-summary-mentor {
            font-size: 0.82rem;
            color: var(--checkout-text-muted);
            margin-bottom: 0;
        }

        /* Voucher Box */
        .voucher-section {
            background: var(--checkout-primary-soft);
            border: 1px dashed var(--checkout-primary);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
        }

        .voucher-input-group {
            display: flex;
            gap: 8px;
        }

        .voucher-input-group input {
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .voucher-badge-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            padding: 4px 10px;
            border-radius: 20px;
            background: rgba(19, 138, 132, 0.15);
            color: var(--checkout-primary);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid transparent;
            margin-right: 6px;
            margin-top: 6px;
        }

        .voucher-badge-chip:hover {
            background: var(--checkout-primary);
            color: #fff;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.97);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Price Breakdown */
        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 0.9rem;
            color: var(--checkout-text-muted);
        }

        .price-row.total-row {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid var(--checkout-card-border);
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--checkout-text-main);
        }

        .price-row.total-row .total-amount {
            color: var(--checkout-primary);
            font-size: 1.35rem;
        }

        .price-row.total-row .total-amount.is-free {
            color: #10b981;
        }

        /* Button Action */
        .btn-checkout-submit {
            background: linear-gradient(135deg, #138a84 0%, #0d6561 100%);
            border: none;
            color: #fff;
            padding: 14px 20px;
            font-size: 1.05rem;
            font-weight: 700;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(19, 138, 132, 0.3);
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
        }

        .btn-checkout-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(19, 138, 132, 0.4);
            color: #fff;
        }

        .btn-checkout-submit.is-free-btn {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
        }

        .btn-checkout-submit.is-free-btn:hover {
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.45);
        }

        /* Trust Badges */
        .trust-badges {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 16px;
            font-size: 0.78rem;
            color: var(--checkout-text-muted);
        }

        .trust-badges span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .trust-badges i {
            color: var(--checkout-primary);
        }

        /* Modal Konfirmasi & CS */
        .confirmation-modal .modal-content {
            border-radius: 18px;
            border: none;
            background: var(--checkout-card-bg);
            color: var(--checkout-text-main);
            overflow: hidden;
        }

        .confirmation-modal .modal-header {
            background: linear-gradient(135deg, #138a84, #0d6561);
            color: #fff;
            border: none;
            padding: 22px 28px;
        }

        .confirmation-modal .modal-header h4 {
            color: #fff;
            font-weight: 800;
            margin: 0;
            font-size: 1.25rem;
        }

        .cs-card-box {
            background: linear-gradient(135deg, rgba(37, 211, 102, 0.08) 0%, rgba(19, 138, 132, 0.05) 100%);
            border: 1px solid rgba(37, 211, 102, 0.3);
            border-radius: 14px;
            padding: 18px;
            margin-top: 20px;
        }

        .cs-wa-btn {
            background: #25D366;
            color: #fff;
            font-weight: 700;
            padding: 12px 18px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1rem;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(37, 211, 102, 0.35);
            transition: all 0.25s ease;
        }

        .cs-wa-btn:hover {
            background: #1eb956;
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 211, 102, 0.45);
        }

        .copy-btn {
            background: transparent;
            border: 1px solid var(--checkout-card-border);
            color: var(--checkout-text-muted);
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 0.78rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .copy-btn:hover {
            background: var(--checkout-primary-soft);
            color: var(--checkout-primary);
            border-color: var(--checkout-primary);
        }

        @media (min-width: 768px) {
            .digital-product-notice {
                flex-direction: row;
            }
        }
    </style>
@endpush

@section('main')
    @php
        // Safe fallbacks if course is passed or not
        $courseTitle = $course->title ?? 'Program Pembelajaran Nahwu & Bahasa Arab';
        $coursePrice = isset($course->price) ? (float) $course->price : 250000;
        $courseThumbnail = $course->thumbnail ?? null;
        $courseMentor = $course->mentor->name ?? 'Ustadz Pembimbing Al-Fuadi';
        $initialTotal = $coursePrice;
    @endphp

    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Checkout Kursus</h1>
            </div>

            <div class="section-body">
                @include('layouts.alert')
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Digital Product Notice -->
                <div class="digital-product-notice">
                    <div class="icon-circle">
                        <i class="fas fa-info"></i>
                    </div>
                    <div>
                        <div class="notice-title">Produk Digital (Akses Kursus Online)</div>
                        <div class="notice-desc">
                            Kursus ini berupa materi online & video interaktif. Akses pembelajaran akan langsung aktif di
                            akun Anda setelah pendaftaran terkonfirmasi.
                        </div>
                    </div>
                </div>

                <!-- Form Checkout -->
                <form id="checkoutForm"
                    action="{{ isset($course) ? route('courses.checkout.process', $course->slug) : '#' }}" method="POST">
                    @csrf
                    <input type="hidden" name="voucher_code" id="inputVoucherCode" value="">

                    <div class="row">
                        <!-- LEFT COLUMN: Data Pemesan & Metode Pembayaran -->
                        <div class="col-12 col-lg-7">
                            <!-- Data Pemesan -->
                            <div class="checkout-card">
                                <div class="checkout-card-header">
                                    <h5><i class="fas fa-user-circle"></i> Informasi Peserta</h5>
                                </div>
                                <div class="checkout-card-body">
                                    @guest
                                        <div class="alert alert-light border mb-3">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span>Sudah punya akun Al-Fuadi?</span>
                                                <a href="{{ route('login') }}"
                                                    class="btn btn-sm btn-outline-primary font-weight-bold">
                                                    Login Sekarang
                                                </a>
                                            </div>
                                        </div>
                                    @endguest

                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-600">Nama Lengkap</label>
                                            <input type="text" class="form-control" name="buyer_name"
                                                value="{{ auth()->user()->name ?? old('buyer_name', '') }}"
                                                placeholder="Nama Lengkap Anda" required
                                                {{ auth()->check() ? 'readonly' : '' }}>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label class="font-weight-600">Alamat Email</label>
                                            <input type="email" class="form-control" name="buyer_email"
                                                value="{{ auth()->user()->email ?? old('buyer_email', '') }}"
                                                placeholder="email@anda.com" required
                                                {{ auth()->check() ? 'readonly' : '' }}>
                                        </div>
                                        <div class="col-12 form-group mb-0">
                                            <label class="font-weight-600">Nomor WhatsApp / HP Aktif</label>
                                            <input type="tel" class="form-control" name="whatsapp" id="inputWhatsapp"
                                                value="{{ auth()->user()->phone ?? old('whatsapp', '') }}"
                                                placeholder="Contoh: 081234567890" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Metode Pembayaran -->
                            <div class="checkout-card" id="paymentMethodCard">
                                <div class="checkout-card-header">
                                    <h5><i class="fas fa-university"></i> Metode Pembayaran</h5>
                                </div>
                                <div class="checkout-card-body">
                                    <div class="alert alert-light border mb-0">
                                        <div class="font-weight-bold mb-1">
                                            <i class="fas fa-shield-alt text-success mr-1"></i>
                                            Pembayaran aman melalui Midtrans
                                        </div>
                                        <div class="text-muted small">
                                            Pilih metode pembayaran yang tersedia setelah menekan tombol
                                            <strong>Bayar Sekarang</strong>.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN: Ringkasan Kursus, Voucher & Rincian Pembayaran -->
                        <div class="col-12 col-lg-5">
                            <div class="checkout-card">
                                <div class="checkout-card-header">
                                    <h5><i class="fas fa-receipt"></i> Ringkasan Pesanan</h5>
                                </div>
                                <div class="checkout-card-body">
                                    <!-- Ringkasan Item Kursus -->
                                    <div class="course-summary-box">
                                        @if ($courseThumbnail)
                                            <img src="{{ asset('storage/' . $courseThumbnail) }}"
                                                alt="{{ $courseTitle }}" class="course-summary-thumb">
                                        @else
                                            <div
                                                class="course-summary-thumb d-flex align-items-center justify-content-center text-secondary">
                                                <i class="fas fa-book-open fa-2x"></i>
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <div class="course-summary-title">{{ $courseTitle }}</div>
                                            <p class="course-summary-mentor">
                                                <i class="fas fa-user-tie mr-1 text-muted"></i> {{ $courseMentor }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Redeem Voucher -->
                                    <div class="voucher-section">
                                        <label class="font-weight-bold text-dark mb-1" style="font-size: 0.88rem;">
                                            Punya Kode Voucher?
                                        </label>
                                        <div class="voucher-input-group">
                                            <input type="text" class="form-control" id="voucherCodeInput"
                                                placeholder="Masukkan kode promo">
                                            <button type="button" class="btn btn-primary" id="btnApplyVoucher"
                                                onclick="applyVoucher()">
                                                Terapkan
                                            </button>
                                        </div>

                                        <div id="voucherMessage" class="mt-2 small" style="display: none;"></div>
                                    </div>

                                    <!-- Resume -->
                                    <div class="price-breakdown">
                                        <div class="price-row">
                                            <span>Harga Kursus</span>
                                            <span id="displayBasePrice">Rp
                                                {{ number_format($coursePrice, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="price-row" id="rowDiscount" style="display: none; color: #10b981;">
                                            <span>Potongan Voucher <span id="displayDiscountPercentTag"
                                                    class="badge badge-success ml-1">0%</span></span>
                                            <span id="displayDiscountAmount">-Rp 0</span>
                                        </div>

                                        <div class="price-row total-row">
                                            <span>Total Bayar</span>
                                            <span class="total-amount" id="displayTotalAmount">
                                                @if ($coursePrice == 0)
                                                    <span class="text-success font-weight-bold">GRATIS</span>
                                                @else
                                                    Rp {{ number_format($initialTotal, 0, ',', '.') }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button type="button" id="btnSubmitCheckout" class="btn-checkout-submit"
                                            onclick="handleSubmitCheckout()">
                                            <i class="fas fa-lock" id="btnSubmitIcon"></i>
                                            <span id="btnSubmitText">
                                                {{ $coursePrice == 0 ? 'Daftar Sekarang' : 'Bayar Sekarang' }}
                                            </span>
                                        </button>
                                    </div>

                                    <!-- Trust & Security Badges -->
                                    {{-- <div class="trust-badges">
                                    <span><i class="fas fa-shield-alt"></i> Transaksi Aman</span>
                                    <span><i class="fas fa-bolt"></i> Verifikasi Cepat</span>
                                    <span><i class="fas fa-headset"></i> CS Bantuan</span>
                                </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>

@endsection

@push('scripts')
    <script>
        // State Data Checkout
        const courseData = {
            basePrice: {{ $coursePrice }},
            discountPercent: 0,
            discountAmount: 0,
        };

        // Valid Voucher
        const validVouchers = @json($vouchers);

        // Format Rupiah Helper
        function formatRupiah(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }

        // Voucher Apply & Calculate Discount
        function applyVoucher() {
            const input = document.getElementById('voucherCodeInput');
            const code = input.value.trim().toUpperCase();
            const msgDiv = document.getElementById('voucherMessage');

            if (!code) {
                msgDiv.style.display = 'block';
                msgDiv.className = 'mt-2 small text-danger';
                msgDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> Masukkan kode voucher terlebih dahulu.';
                return;
            }

            if (validVouchers[code]) {
                const voucher = validVouchers[code];
                courseData.discountPercent = voucher.percent;
                courseData.discountAmount = Math.floor((courseData.basePrice * voucher.percent) / 100);

                msgDiv.style.display = 'block';
                msgDiv.className = 'mt-2 small text-success';
                msgDiv.innerHTML = `
                <div class="d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-check-circle mr-1"></i> Voucher <strong>${code}</strong> berhasil diterapkan (${voucher.label})</span>
                    <a href="javascript:void(0)" onclick="removeVoucher()" class="text-danger ml-2 font-weight-bold" style="text-decoration: underline;">Hapus</a>
                </div>
            `;

                document.getElementById('inputVoucherCode').value = code;
                recalculateTotal();
            } else {
                msgDiv.style.display = 'block';
                msgDiv.className = 'mt-2 small text-danger';
                msgDiv.innerHTML = '<i class="fas fa-times-circle mr-1"></i> Kode voucher tidak valid.';
            }
        }

        function removeVoucher() {
            document.getElementById('voucherCodeInput').value = '';
            document.getElementById('inputVoucherCode').value = '';
            courseData.discountPercent = 0;
            courseData.discountAmount = 0;

            const msgDiv = document.getElementById('voucherMessage');
            msgDiv.style.display = 'none';
            recalculateTotal();
        }

        function recalculateTotal() {
            let total = 0;
            const isFreeVoucher = courseData.discountPercent >= 100;
            const isCourseFree = courseData.basePrice === 0;

            if (isFreeVoucher || isCourseFree) {
                // Discount 100% or free course
                total = 0;
                // Hide payment methods for free enrollment
                document.getElementById('paymentMethodCard').style.display = 'none';

                // Update Price Shown & Discount
                document.getElementById('rowDiscount').style.display = 'flex';
                document.getElementById('displayDiscountPercentTag').textContent = '100%';
                document.getElementById('displayDiscountAmount').textContent = '-' + formatRupiah(courseData.basePrice);

                document.getElementById('displayTotalAmount').innerHTML =
                    '<span class="text-success font-weight-bold">Rp 0</span>';

                // Change Text & Submit Button Style
                const btnSubmit = document.getElementById('btnSubmitCheckout');
                btnSubmit.className = 'btn-checkout-submit is-free-btn';
                document.getElementById('btnSubmitText').textContent = 'Lanjutkan';

            } else {
                // Paid
                const discountedPrice = Math.max(0, courseData.basePrice - courseData.discountAmount);
                total = discountedPrice;

                // Show payment option for paid enrollment
                document.getElementById('paymentMethodCard').style.display = 'block';

                if (courseData.discountPercent > 0) {
                    document.getElementById('rowDiscount').style.display = 'flex';
                    document.getElementById('displayDiscountPercentTag').textContent = courseData.discountPercent + '%';
                    document.getElementById('displayDiscountAmount').textContent = '-' + formatRupiah(courseData
                        .discountAmount);
                } else {
                    document.getElementById('rowDiscount').style.display = 'none';
                }

                document.getElementById('displayTotalAmount').textContent = formatRupiah(total);

                // Normal Button
                const btnSubmit = document.getElementById('btnSubmitCheckout');
                btnSubmit.className = 'btn-checkout-submit';
                document.getElementById('btnSubmitIcon').className = 'fas fa-lock';
                document.getElementById('btnSubmitText').textContent = 'Bayar Sekarang';

            }

            return total;
        }

        // Submit Checkout Handler
        function handleSubmitCheckout() {
            const form = document.getElementById('checkoutForm');

            // Validasi WhatsApp input if blank
            const waInput = document.getElementById('inputWhatsapp');
            if (waInput && !waInput.value.trim()) {
                alert('Silakan masukkan nomor WhatsApp Anda untuk konfirmasi aktivasi kelas.');
                waInput.focus();
                return;
            }

            recalculateTotal();

            // Tampilkan status loading di tombol
            const btnSubmit = document.getElementById('btnSubmitCheckout');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML =
                '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span> Memproses pesanan...';

            // Submit form ke server (tersimpan ke database transactions)
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', () => {
            recalculateTotal();
        });
    </script>
@endpush
