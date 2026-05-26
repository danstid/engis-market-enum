<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\InsuranceRecord;

class InsuranceService
{
    public function activateForBill(Bill $bill): ?InsuranceRecord
    {
        if ($bill->insurance_amount <= 0) {
            return null;
        }

        return InsuranceRecord::updateOrCreate(
            ['shop_id' => $bill->shop_id, 'coverage_year' => $bill->billing_year],
            [
                'bill_id'    => $bill->id,
                'payment_id' => $bill->payments()->where('status', 'successful')->latest()->value('id'),
                'start_date' => now()->setYear($bill->billing_year)->startOfYear(),
                'end_date'   => now()->setYear($bill->billing_year)->endOfYear(),
                'premium'    => $bill->insurance_amount,
                'status'     => 'active',
            ]
        );
    }

    public function expireOldRecords(): int
    {
        return InsuranceRecord::where('status', 'active')
            ->where('end_date', '<', now())
            ->update(['status' => 'expired']);
    }
}
