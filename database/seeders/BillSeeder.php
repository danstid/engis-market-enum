<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\BillType;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BillSeeder extends Seeder
{
    private const BILLING_YEAR = 2026;

    public function run(): void
    {
        $adminId  = User::first()?->id;
        $dueDate  = now()->setYear(self::BILLING_YEAR)->endOfYear()->format('Y-m-d');

        // Load all active shops with their category
        $shops = Shop::active()
            ->with('category')
            ->get();

        // Pre-load bill types keyed by code suffix for fast lookup
        $rentTypes = BillType::where('code', 'like', '%_RENT')
            ->where('status', 'active')
            ->get()
            ->keyBy(fn ($bt) => explode('_', $bt->code)[0]); // e.g. 'FOOD' => BillType

        $insTypes = BillType::where('code', 'like', '%_INS')
            ->where('status', 'active')
            ->get()
            ->keyBy(fn ($bt) => explode('_', $bt->code)[0]);

        $billsData  = [];
        $skipped    = 0;
        $created    = 0;
        $batchSize  = 100;

        foreach ($shops as $shop) {
            $categoryCode = $shop->category?->code;

            if (! $categoryCode) {
                $skipped++;
                continue;
            }

            $rentType = $rentTypes[$categoryCode] ?? null;
            $insType  = $insTypes[$categoryCode] ?? null;

            if (! $rentType) {
                $skipped++;
                continue;
            }

            // Skip if bill already exists for this shop/year
            $exists = Bill::where('shop_id', $shop->id)
                ->where('year', self::BILLING_YEAR)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $rentAmount = (float) $shop->category->base_rent_amount;
            $insAmount  = (float) ($shop->category->base_insurance_amount ?? 0);
            $total      = $rentAmount + $insAmount;

            // Land Rent bill
            $billsData[] = [
                'bill_number'    => 'BILL-' . self::BILLING_YEAR . '-' . strtoupper(Str::random(8)),
                'shop_id'        => $shop->id,
                'bill_type_id'   => $rentType->id,
                'year'           => self::BILLING_YEAR,
                'quarter'        => null,
                'month'          => null,
                'amount'         => $rentAmount,
                'penalty_amount' => 0.00,
                'total_amount'   => $rentAmount,
                'due_date'       => $dueDate,
                'status'         => 'unpaid',
                'amount_paid'    => 0.00,
                'paid_at'        => null,
                'generated_by'   => $adminId,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];

            // Insurance bill (if insurance type exists)
            if ($insType && $insAmount > 0) {
                $billsData[] = [
                    'bill_number'    => 'BILL-' . self::BILLING_YEAR . '-' . strtoupper(Str::random(8)),
                    'shop_id'        => $shop->id,
                    'bill_type_id'   => $insType->id,
                    'year'           => self::BILLING_YEAR,
                    'quarter'        => null,
                    'month'          => null,
                    'amount'         => $insAmount,
                    'penalty_amount' => 0.00,
                    'total_amount'   => $insAmount,
                    'due_date'       => $dueDate,
                    'status'         => 'unpaid',
                    'amount_paid'    => 0.00,
                    'paid_at'        => null,
                    'generated_by'   => $adminId,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }

            $created++;

            // Flush in batches to avoid memory issues
            if (count($billsData) >= $batchSize) {
                DB::table('bills')->insert($billsData);
                $billsData = [];
            }
        }

        // Insert remaining
        if (! empty($billsData)) {
            DB::table('bills')->insert($billsData);
        }

        $this->command->info("✓ Bills generated for {$created} shops (year " . self::BILLING_YEAR . "). Skipped: {$skipped}.");
    }
}
