<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\BillType;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BillingService
{
    /**
     * Bulk generate bills for a set of shops.
     * Returns ['created' => int, 'skipped' => int]
     */
    public function generateBulk(array $shopIds, int $year, int $billTypeId, string $dueDate, User $actor): array
    {
        $billType = BillType::findOrFail($billTypeId);
        $shops    = Shop::with('category')
            ->whereIn('id', $shopIds)
            ->where('status', 'active')
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($shops as $shop) {
            $bill = $this->generateForShop($shop, $year, $billType, $dueDate, $actor);
            $bill->wasRecentlyCreated ? $created++ : $skipped++;
        }

        return ['created' => $created, 'skipped' => $skipped];
    }

    /**
     * Generate a single bill — idempotent (skip if already exists for shop+year+bill_type).
     */
    public function generateForShop(Shop $shop, int $year, BillType $billType, string $dueDate, User $actor): Bill
    {
        $existing = Bill::where('shop_id', $shop->id)
            ->where('year', $year)
            ->where('bill_type_id', $billType->id)
            ->whereNull('deleted_at')
            ->first();

        if ($existing) {
            return $existing; // idempotency — wasRecentlyCreated = false
        }

        return DB::transaction(function () use ($shop, $year, $billType, $dueDate, $actor) {
            [$rentAmount, $insuranceAmount] = $this->calculateAmounts($shop, $billType);
            $total = $rentAmount + $insuranceAmount;

            $bill = Bill::create([
                'bill_number'    => $this->generateBillNumber($shop, $year, $billType),
                'shop_id'        => $shop->id,
                'bill_type_id'   => $billType->id,
                'year'           => $year,
                'amount'         => $rentAmount,
                'penalty_amount' => 0,
                'total_amount'   => $total,
                'due_date'       => $dueDate,
                'status'         => 'unpaid',
                'amount_paid'    => 0,
                'generated_by'   => $actor->id,
            ]);

            AuditLog::record('bill_generated', $bill, [], [
                'shop_number'  => $shop->shop_number,
                'year'         => $year,
                'bill_type'    => $billType->code,
                'rent_amount'  => $rentAmount,
                'insurance'    => $insuranceAmount,
                'total'        => $total,
            ]);

            return $bill;
        });
    }

    /**
     * Calculate rent and insurance amounts using dimension-adjusted formula:
     * base x (length x width / 10) + 10% insurance
     */
    private function calculateAmounts(Shop $shop, BillType $billType): array
    {
        $category   = $shop->category;
        $baseRent   = (float) $category->base_rent_amount;

        // Dimension adjustment: normalize to 10 sqm baseline
        $length     = (float) ($shop->dimensions_length ?? 3);
        $width      = (float) ($shop->dimensions_width ?? 3);
        $floorArea  = $length * $width;
        $rentAmount = round($baseRent * ($floorArea / 10), 2);

        // Insurance: 10% of adjusted rent
        $insurance  = round($rentAmount * 0.10, 2);

        return [$rentAmount, $insurance];
    }

    public function applyPenalty(Bill $bill, float $penaltyRate = 0.1): Bill
    {
        if ($bill->status === 'paid') {
            return $bill;
        }

        $penalty = round((float) $bill->amount * $penaltyRate, 2);

        AuditLog::record('penalty_applied', $bill, ['penalty_amount' => $bill->penalty_amount], ['penalty_amount' => $penalty]);

        $bill->update([
            'penalty_amount' => $penalty,
            'total_amount'   => (float) $bill->amount + $penalty,
        ]);

        return $bill->fresh();
    }

    private function generateBillNumber(Shop $shop, int $year, BillType $billType): string
    {
        return strtoupper(sprintf(
            'BILL-%s-%s-%d-%s',
            $shop->shop_number,
            $billType->code,
            $year,
            Str::upper(Str::random(4))
        ));
    }
}
