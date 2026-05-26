<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 60)->unique();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bill_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->unsignedSmallInteger('billing_year');
            $table->string('qr_code', 100)->nullable()->unique();
            $table->string('pdf_path')->nullable();
            $table->timestamp('generated_at');
            $table->timestamps();

            $table->index('shop_id');
            $table->index('billing_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
