<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insurance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bill_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('year');
            $table->string('provider_name')->nullable();
            $table->string('policy_number', 80)->nullable()->unique();
            $table->decimal('amount', 12, 2);
            $table->date('start_date');
            $table->date('expiry_date');
            $table->enum('status', ['active', 'expired', 'pending', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->unique(['shop_id', 'year']);
            $table->index('status');
            $table->index('shop_id');
            $table->index('expiry_date');
            $table->index('created_at');
        });

        DB::statement('ALTER TABLE insurance_records ADD CONSTRAINT insurance_amount_positive CHECK (amount > 0)');
        DB::statement('ALTER TABLE insurance_records ADD CONSTRAINT insurance_expiry_after_start CHECK (expiry_date > start_date)');
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_records');
    }
};
