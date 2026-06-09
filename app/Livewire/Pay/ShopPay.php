<?php

namespace App\Livewire\Pay;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Shop;
use App\Services\PaymentService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.pay')]
#[Title('Pay Your Bill — IMERMS')]
class ShopPay extends Component
{
    // ── Step 1: lookup ─────────────────────────────────────────────────────────
    public string $shop_number = '';
    public ?Shop  $shop        = null;

    // ── Step 2: select bill ────────────────────────────────────────────────────
    public ?int $selected_bill_id = null;

    // ── Step 3: processing ─────────────────────────────────────────────────────
    public string $status  = 'idle'; // idle | processing | success | failed
    public string $message = '';
    public ?string $receipt_number = null;

    public function mount(): void
    {
        // Handle redirect back from Paystack verify controller
        if (session('pay_status')) {
            $this->status         = session('pay_status');
            $this->message        = session('pay_message', '');
            $this->receipt_number = session('pay_receipt');
        }
    }

    public function lookupShop(): void
    {
        $this->validate(['shop_number' => 'required|string']);

        $shop = Shop::where('shop_number', strtoupper(trim($this->shop_number)))
            ->with(['market:id,name', 'line:id,name'])
            ->first();

        if (! $shop) {
            $this->addError('shop_number', 'Shop number not found. Please check and try again.');
            return;
        }

        $this->shop = $shop;
        $this->selected_bill_id = null;
    }

    public function selectBill(int $id): void
    {
        $this->selected_bill_id = $id;
    }

    public function initiatePay(): void
    {
        if (! $this->selected_bill_id || ! $this->shop) return;

        $bill = Bill::find($this->selected_bill_id);

        if (! $bill || $bill->shop_id !== $this->shop->id || $bill->balance <= 0) {
            $this->status  = 'failed';
            $this->message = 'Invalid bill or no outstanding balance.';
            return;
        }

        $this->status = 'processing';

        try {
            $result = app(PaymentService::class)->initializeOnline(
                $bill,
                'paystack',
                'SHOP-PAY-' . Str::uuid(),
                route('pay.callback')
            );

            // Redirect to Paystack checkout
            $this->redirect($result['checkout_url']);
        } catch (\Throwable $e) {
            $this->status  = 'failed';
            $this->message = 'Could not initiate payment. Please try again.';
        }
    }

    // Called after Paystack redirects back
    public function handleCallback(string $reference): void
    {
        try {
            $payment = app(PaymentService::class)->verifyOnline($reference);

            if ($payment->status === 'completed') {
                $this->status         = 'success';
                $this->receipt_number = $payment->receipt?->receipt_number;
                $this->message        = '₦' . number_format($payment->amount, 2) . ' payment confirmed!';
            } else {
                $this->status  = 'failed';
                $this->message = 'Payment was not successful. Please try again.';
            }
        } catch (\Throwable $e) {
            $this->status  = 'failed';
            $this->message = 'Could not verify payment. Please contact support.';
        }
    }

    public function render(): \Illuminate\View\View
    {
        $bills = $this->shop
            ? Bill::where('shop_id', $this->shop->id)
                ->whereIn('status', ['unpaid', 'partial', 'overdue'])
                ->with('billType:id,name')
                ->orderByDesc('year')
                ->get()
            : collect();

        return view('livewire.pay.shop-pay', compact('bills'));
    }
}
