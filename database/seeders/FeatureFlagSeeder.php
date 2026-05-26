<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class FeatureFlagSeeder extends Seeder
{
    private array $flags = [
        [
            'key'         => 'online_payment',
            'enabled'     => true,
            'description' => 'Enable Paystack and Flutterwave online payment channels',
        ],
        [
            'key'         => 'sms_notifications',
            'enabled'     => true,
            'description' => 'Enable SMS notifications via Termii or Africa\'s Talking',
        ],
        [
            'key'         => 'insurance_module',
            'enabled'     => true,
            'description' => 'Enable annual insurance tracking and renewal',
        ],
        [
            'key'         => 'mobile_sync',
            'enabled'     => true,
            'description' => 'Enable offline-first mobile app sync endpoint',
        ],
        [
            'key'         => 'penalty_auto_apply',
            'enabled'     => false,
            'description' => 'Automatically apply 10% penalty to overdue bills',
        ],
        [
            'key'         => 'bulk_bill_generation',
            'enabled'     => true,
            'description' => 'Allow bulk bill generation for entire markets',
        ],
        [
            'key'         => 'qr_verification',
            'enabled'     => true,
            'description' => 'Enable QR code scanning for shop verification',
        ],
    ];

    public function run(): void
    {
        foreach ($this->flags as $flag) {
            FeatureFlag::firstOrCreate(['key' => $flag['key']], $flag);
        }

        $this->command->info('✓ ' . count($this->flags) . ' feature flags seeded.');
    }
}
