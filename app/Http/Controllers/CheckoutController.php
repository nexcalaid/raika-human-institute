<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Transaction;
use App\Models\Voucher;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $courseId = $request->query('course_id');
        $course = $courseId
            ? Course::where('is_active', true)->findOrFail($courseId)
            : Course::where('is_active', true)->firstOrFail();

        $existingEnrollment = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->first();

        if ($existingEnrollment && $course->type === 'permanen') {
            return redirect()->route('belajar', $course->slug)
                ->with('success', 'Anda sudah memiliki akses permanen untuk kelas ini.');
        }

        return view('member.checkout', compact('course', 'existingEnrollment'));
    }

    public function validateVoucher(Request $request): JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string'],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $course = Course::findOrFail($request->course_id);
        $voucher = Voucher::where('code', strtoupper(trim($request->code)))->first();

        if (! $voucher || ! $voucher->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode voucher tidak ditemukan atau sudah tidak berlaku.',
            ], 422);
        }

        $discountAmount = (int) round($course->price * ($voucher->discount_percent / 100));
        $netAmount = max(0, $course->price - $discountAmount);

        return response()->json([
            'valid' => true,
            'code' => $voucher->code,
            'discount_percent' => $voucher->discount_percent,
            'discount_amount' => $discountAmount,
            'net_amount' => $netAmount,
            'message' => "Voucher {$voucher->code} diterapkan (Diskon {$voucher->discount_percent}%).",
        ]);
    }

    public function process(CheckoutRequest $request, MidtransService $midtrans): JsonResponse
    {
        $course = Course::where('is_active', true)->findOrFail($request->course_id);
        $user = $request->user();

        $existingPermanen = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('access_type', 'permanen')
            ->where('status', 'active')
            ->exists();

        if ($existingPermanen) {
            return response()->json([
                'message' => 'Anda sudah memiliki akses permanen untuk kelas ini.',
            ], 422);
        }

        $transaction = DB::transaction(function () use ($request, $course, $user, $midtrans) {
            $grossAmount = $course->price;
            $discountAmount = 0;
            $voucherCode = null;

            if ($request->filled('voucher_code')) {
                $voucher = Voucher::where('code', strtoupper(trim($request->voucher_code)))->first();
                if ($voucher && $voucher->isValid()) {
                    $voucherCode = $voucher->code;
                    $discountAmount = (int) round($grossAmount * ($voucher->discount_percent / 100));
                }
            }

            $netAmount = max(1000, $grossAmount - $discountAmount);
            $orderId = 'RAIKA-MID-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            $tx = Transaction::create([
                'order_id' => $orderId,
                'user_id' => $user->id,
                'course_id' => $course->id,
                'voucher_code' => $voucherCode,
                'gross_amount' => $grossAmount,
                'discount_amount' => $discountAmount,
                'net_amount' => $netAmount,
                'status' => 'pending',
            ]);

            $snapToken = $midtrans->createSnapToken($tx);
            $tx->update(['snap_token' => $snapToken]);

            return $tx;
        });

        return response()->json([
            'order_id' => $transaction->order_id,
            'snap_token' => $transaction->snap_token,
            'net_amount' => $transaction->net_amount,
        ]);
    }

    public function success(Request $request): View
    {
        $transaction = $request->filled('order_id')
            ? Transaction::with('course')->where('order_id', $request->order_id)->first()
            : null;

        return view('member.pembayaran_berhasil', compact('transaction'));
    }

    public function failed(Request $request): View
    {
        $transaction = $request->filled('order_id')
            ? Transaction::with('course')->where('order_id', $request->order_id)->first()
            : null;

        return view('member.pembayaran_gagal', compact('transaction'));
    }
}
