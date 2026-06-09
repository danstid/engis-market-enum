<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enumerator_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enumerator_id')->constrained()->cascadeOnDelete();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->foreignId('market_line_id')->nullable()->constrained('market_lines')->nullOnDelete();
            $table->date('assigned_date');
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            // One enumerator can only be assigned to a market+line once per day
            $table->unique(['enumerator_id', 'market_id', 'market_line_id', 'assigned_date'], 'unique_daily_assignment');
            $table->index('assigned_date');
            $table->index('enumerator_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enumerator_assignments');
    }
};
