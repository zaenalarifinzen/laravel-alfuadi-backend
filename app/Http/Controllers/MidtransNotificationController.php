<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'order_id' => 'required|string|max:255',
            'status_code' => 'required|string',
            'gross_amount' => 'required|numeric',
            'signature_key' => 'required|string',
            'transaction_status' => 'required|string',
            'fraud_status' => 'nullable|string',
        ]);

        $signatureSecret = config('services.midtrans.signature_secret');

        if (!$signatureSecret) {
            Log::error('Midtrans notification received without a configured signature secret.');

            return response()->json(['message' => 'Payment gateway is not configured.'], 503);
        }

        $expectedSignature = hash(
            'sha512',
            $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $signatureSecret
        );

        if (!hash_equals($expectedSignature, $payload['signature_key'])) {
            Log::warning('Midtrans notification signature verification failed.', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $transaction = Transaction::where('invoice_code', $payload['order_id'])->first();

        if (!$transaction) {
            Log::warning('Midtrans notification references an unknown order.', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json(['message' => 'Transaction not found.'], 404);
        }

        if ($transaction->payment_method !== 'midtrans_snap') {
            Log::warning('Midtrans notification references a non-Midtrans transaction.', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json(['message' => 'Invalid payment method.'], 422);
        }

        $grossAmountInCents = (int) round((float) $payload['gross_amount'] * 100);
        $expectedAmountInCents = (int) round((float) $transaction->total_amount * 100);

        if ($grossAmountInCents !== $expectedAmountInCents) {
            Log::warning('Midtrans notification amount does not match the transaction.', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json(['message' => 'Amount mismatch.'], 422);
        }

        DB::transaction(function () use ($payload, $transaction) {
            $lockedTransaction = Transaction::query()->lockForUpdate()->findOrFail($transaction->id);

            if ($lockedTransaction->isPaid()) {
                return;
            }

            $isSuccessful = $payload['transaction_status'] === 'settlement'
                || (
                    $payload['transaction_status'] === 'capture'
                    && ($payload['fraud_status'] ?? null) === 'accept'
                );

            if ($isSuccessful) {
                $lockedTransaction->markAsPaid();

                return;
            }

            if (in_array($payload['transaction_status'], ['cancel', 'deny', 'expire'], true)) {
                $lockedTransaction->markAsCancelled(
                    'Pembayaran Midtrans berstatus ' . $payload['transaction_status'] . '.'
                );
            }
        });

        return response()->json(['message' => 'Notification processed.']);
    }
}
