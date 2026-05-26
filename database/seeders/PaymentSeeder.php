<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    private const TOTAL_PAYMENTS = 200;

    public function run(): void
    {
        // Pick bills that don't already have a completed payment
        $bills = Bill::whereIn('status', ['unpaid', 'partial', 'overdue'])
            ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'completed'))
            ->with('shop')
            ->inRandomOrder()
            ->limit(self::TOTAL_PAYMENTS)
            ->get();

        if ($bills->isEmpty()) {
            $this->command->warn('No eligible bills found for payment seeding.');
            return;
        }

        $channels = ['paystack', 'flutterwave', 'cash', 'bank_transfer', 'pos'];
        // Weighted: 40% online, 60% offline
        $weights  = [20, 20, 30, 20, 10];

        $created = 0;

        foreach ($bills as $bill) {
            $channel = $this->weightedRandom($channels, $weights);

            $factory = Payment::factory()->forBill($bill);

            match ($channel) {
                'paystack'      => $factory->paystack()->create(),
                'flutterwave'   => $factory->flutterwave()->create(),
                default         => $factory->cash()->create(),
            };

            $created++;
        }

        $this->command->info("✓ {$created} payments seeded with receipts.");
    }

    private function weightedRandom(array $items, array $weights): string
    {
        $total  = array_sum($weights);
        $rand   = mt_rand(1, $total);
        $cumulative = 0;

        foreach ($items as $i => $item) {
            $cumulative += $weights[$i];
            if ($rand <= $cumulative) {
                return $item;
            }
        }

        return $items[0];
    }
}
