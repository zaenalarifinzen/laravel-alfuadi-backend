<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_with_invalid_signature_does_not_pay_transaction(): void
    {
        $transaction = $this->createPendingTransaction();
        $payload = $this->notificationPayload($transaction);
        $payload['signature_key'] = 'invalid-signature';

        $this->postJson('/api/midtrans/notification', $payload)
            ->assertForbidden();

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_settlement_notification_pays_and_enrolls_once(): void
    {
        $transaction = $this->createPendingTransaction();
        $payload = $this->notificationPayload($transaction);

        $this->postJson('/api/midtrans/notification', $payload)->assertOk();
        $this->postJson('/api/midtrans/notification', $payload)->assertOk();

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'paid',
        ]);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $transaction->user_id,
            'course_id' => $transaction->course_id,
        ]);
        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_notification_with_mismatched_amount_is_rejected(): void
    {
        $transaction = $this->createPendingTransaction();
        $payload = $this->notificationPayload($transaction, '124999.00');

        $this->postJson('/api/midtrans/notification', $payload)
            ->assertUnprocessable();

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_notification_cannot_pay_a_different_payment_method(): void
    {
        $transaction = $this->createPendingTransaction();
        $transaction->update(['payment_method' => 'bank_transfer']);

        $this->postJson('/api/midtrans/notification', $this->notificationPayload($transaction))
            ->assertUnprocessable();

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_pending_midtrans_transaction_can_resume_payment(): void
    {
        $transaction = $this->createPendingTransaction();
        $transaction->update(['snap_token' => 'test-snap-token']);
        config(['services.midtrans.client_key' => 'test-client-key']);

        $this->actingAs($transaction->user)
            ->get(route('transactions.show', $transaction))
            ->assertOk()
            ->assertSee('Lanjutkan Pembayaran')
            ->assertSee('test-client-key');
    }

    public function test_checkout_page_displays_snap_payment_and_vouchers(): void
    {
        $user = User::factory()->user()->create();
        $course = $this->createCourse($user);

        $this->actingAs($user)
            ->get(route('courses.checkout', $course->slug))
            ->assertOk()
            ->assertSee('Pembayaran aman melalui Midtrans')
            ->assertSee('ALFUADI100');
    }

    public function test_free_voucher_total_is_calculated_on_the_server(): void
    {
        $user = User::factory()->user()->create();
        $course = $this->createCourse($user);

        $this->actingAs($user)
            ->post(route('courses.checkout.process', $course->slug), [
                'whatsapp' => '08123456789',
                'voucher_code' => 'ALFUADI100',
                'discount_percent' => 0,
                'total_amount' => 1,
            ])
            ->assertRedirect(route('enrollments'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'course_id' => $course->id,
            'total_amount' => 0,
            'status' => 'paid',
            'payment_method' => 'free_voucher',
        ]);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);
    }

    private function createPendingTransaction(): Transaction
    {
        config(['services.midtrans.server_key' => 'test-server-key']);
        config(['services.midtrans.signature_secret' => 'test-signature-secret']);

        $user = User::factory()->user()->create();
        $course = $this->createCourse($user);

        return Transaction::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'invoice_code' => 'INV-TEST-' . uniqid(),
            'base_price' => 125000,
            'total_amount' => 125000,
            'payment_method' => 'midtrans_snap',
            'buyer_name' => $user->name,
            'buyer_email' => $user->email,
            'buyer_phone' => '08123456789',
            'status' => 'pending',
        ]);
    }

    private function createCourse(User $mentor): Course
    {
        $category = Category::create(['name' => 'Kategori Uji']);

        return Course::create([
            'mentor_id' => $mentor->id,
            'category_id' => $category->id,
            'title' => 'Kursus Uji Midtrans',
            'description' => 'Kursus untuk pengujian pembayaran.',
            'price' => 125000,
            'status' => 'published',
        ]);
    }

    private function notificationPayload(Transaction $transaction, string $grossAmount = '125000.00'): array
    {
        $payload = [
            'order_id' => $transaction->invoice_code,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
        ];
        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . 'test-signature-secret'
        );

        return $payload;
    }
}
