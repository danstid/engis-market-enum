<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enumerators', function (Blueprint $table) {
            $table->json('assigned_lines')->nullable()->after('assigned_markets');
        });
    }

    public function down(): void
    {
        Schema::table('enumerators', function (Blueprint $table) {
            $table->dropColumn('assigned_lines');
        });
    }
};
