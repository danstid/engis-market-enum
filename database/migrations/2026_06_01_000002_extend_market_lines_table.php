<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('market_lines', function (Blueprint $table) {
            $table->unsignedSmallInteger('stall_count_capacity')->default(0)->after('line_number');
            $table->unsignedSmallInteger('current_stall_count')->default(0)->after('stall_count_capacity');
            $table->json('category_tags')->nullable()->after('current_stall_count');
        });
    }

    public function down(): void
    {
        Schema::table('market_lines', function (Blueprint $table) {
            $table->dropColumn(['stall_count_capacity', 'current_stall_count', 'category_tags']);
        });
    }
};
