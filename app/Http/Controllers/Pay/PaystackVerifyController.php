<?php

namespace App\Http\Controllers\Pay;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaystackVerifyController extends Controller
{
    public function __invoke(Request $request, PaymentService $paymentService)
    {
        $reference = $request->input('reference');

        if (! $reference) {
            return redirect()->route('pay.shop')->with('pay_error', 'Missing payment reference.');
        }

        try {
            $payment = $paymentService->verifyOnline($reference);

            $status  = $payment->status === 'completed' ? 'success' : 'failed';
            $amount  = number_format($payment->amount, 2);
            $receipt = $payment->receipt?->receipt_number;

            return redirect()->route('pay.shop')->with([
                'pay_status'  => $status,
                'pay_message' => $status === 'success'
                    ? "₦{$amount} payment confirmed!"
                    : 'Payment was not successful. Please try again.',
                'pay_receipt' => $receipt,
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('pay.shop')->with([
                'pay_status'  => 'failed',
                'pay_message' => 'Could not verify payment. Please contact support.',
            ]);
        }
    }
}
