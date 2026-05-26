<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->string('bill_number', 60)->unique();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bill_type_id')->constrained('bill_types')->restrictOnDelete();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('quarter')->nullable()->comment('1-4, null for annual');
            $table->unsignedTinyInteger('month')->nullable()->comment('1-12, null for non-monthly');
            $table->decimal('amount', 12, 2);
            $table->decimal('penalty_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'partial', 'paid', 'overdue', 'waived', 'cancelled'])->default('unpaid');
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['shop_id', 'bill_type_id', 'year', 'quarter', 'month'], 'bills_unique_period');
            $table->index('status');
            $table->index('shop_id');
            $table->index('year');
            $table->index('due_date');
            $table->index('created_at');
        });

        // Check constraints
        DB::statement('ALTER TABLE bills ADD CONSTRAINT bills_amount_positive CHECK (amount > 0)');
        DB::statement('ALTER TABLE bills ADD CONSTRAINT bills_total_positive CHECK (total_amount > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
