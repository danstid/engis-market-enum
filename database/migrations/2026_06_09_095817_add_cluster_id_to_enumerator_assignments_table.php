<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enumerator_assignments', function (Blueprint $table) {
            $table->char('cluster_id', 36)->nullable()->after('notes')->index();
        });
    }

    public function down(): void
    {
        Schema::table('enumerator_assignments', function (Blueprint $table) {
            $table->dropColumn('cluster_id');
        });
    }
};
