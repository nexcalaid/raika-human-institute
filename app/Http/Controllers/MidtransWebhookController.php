<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\Voucher;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;

        if (! $orderId) {
            return response()->json(['message' => 'Order ID missing'], 400);
        }

        $transaction = Transaction::with('course')->where('order_id', $orderId)->first();
        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $internalStatus = match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? 'pending' : 'success',
            'settlement' => 'success',
            'pending' => 'pending',
            'deny' => 'failed',
            'cancel' => 'cancelled',
            'expire' => 'expired',
            default => $transaction->status,
        };

        DB::transaction(function () use ($transaction, $internalStatus, $paymentType, $payload) {
            $wasAlreadySuccess = $transaction->status === 'success';

            $transaction->update([
                'status' => $internalStatus,
                'payment_type' => $paymentType ?? $transaction->payment_type,
                'paid_at' => $internalStatus === 'success' ? ($transaction->paid_at ?? now()) : $transaction->paid_at,
                'raw_notification' => $payload,
            ]);

            if ($internalStatus === 'success' && ! $wasAlreadySuccess) {
                if ($transaction->voucher_code) {
                    Voucher::where('code', $transaction->voucher_code)->increment('used_count');
                }

                $course = $transaction->course;
                $existingEnrollment = Enrollment::where('user_id', $transaction->user_id)
                    ->where('course_id', $course->id)
                    ->first();

                if ($course->type === 'permanen') {
                    Enrollment::updateOrCreate(
                        [
                            'user_id' => $transaction->user_id,
                            'course_id' => $course->id,
                        ],
                        [
                            'transaction_id' => $transaction->id,
                            'access_type' => 'permanen',
                            'status' => 'active',
                            'started_at' => $existingEnrollment?->started_at ?? now(),
                            'expires_at' => null,
                        ]
                    );
                } else {
                    $baseExpiry = ($existingEnrollment && $existingEnrollment->status === 'active' && $existingEnrollment->expires_at && $existingEnrollment->expires_at->isFuture())
                        ? $existingEnrollment->expires_at
                        : now();

                    Enrollment::updateOrCreate(
                        [
                            'user_id' => $transaction->user_id,
                            'course_id' => $course->id,
                        ],
                        [
                            'transaction_id' => $transaction->id,
                            'access_type' => 'bulanan',
                            'status' => 'active',
                            'started_at' => $existingEnrollment?->started_at ?? now(),
                            'expires_at' => $baseExpiry->copy()->addDays(30),
                        ]
                    );
                }

                Notification::create([
                    'user_id' => $transaction->user_id,
                    'type' => 'payment',
                    'title' => 'Pembayaran Berhasil',
                    'body' => "Akses kelas {$course->title} telah aktif.",
                    'url' => route('belajar', $course->slug),
                    'is_read' => false,
                ]);
            }
        });

        return response()->json(['message' => 'OK']);
    }
}
