<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\InsuranceRecord;
use Illuminate\Support\Str;

class InsuranceService
{
    public function activateForBill(Bill $bill): ?InsuranceRecord
    {
        // Insurance = 10% of adjusted rent (stored as penalty_amount on bill or derived)
        // Use bill->amount * 10% if no explicit insurance field
        $insuranceAmount = round((float) $bill->amount * 0.10, 2);

        if ($insuranceAmount <= 0) {
            return null;
        }

        $latestPaymentId = $bill->payments()
            ->where('status', 'completed')
            ->latest()
            ->value('id');

        return InsuranceRecord::updateOrCreate(
            ['shop_id' => $bill->shop_id, 'year' => $bill->year],
            [
                'bill_id'        => $bill->id,
                'payment_id'     => $latestPaymentId,
                'amount'         => $insuranceAmount,
                'provider_name'  => null,
                'policy_number'  => 'POL-' . strtoupper(Str::random(10)),
                'start_date'     => now()->setYear($bill->year)->startOfYear(),
                'expiry_date'    => now()->setYear($bill->year)->endOfYear(),
                'status'         => 'active',
            ]
        );
    }

    public function expireOldRecords(): int
    {
        return InsuranceRecord::where('status', 'active')
            ->where('expiry_date', '<', today())
            ->update(['status' => 'expired']);
    }

    public function cancel(InsuranceRecord $record, string $reason = ''): void
    {
        $record->update(['status' => 'cancelled']);
    }
}
