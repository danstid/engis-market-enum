<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('markets', function (Blueprint $table) {
            $table->string('zone', 60)->nullable()->after('lga');
            $table->text('boundary_geojson')->nullable()->after('address');
            $table->unsignedInteger('estimated_stall_count')->default(0)->after('boundary_geojson');
            $table->unsignedInteger('enumerated_stall_count')->default(0)->after('estimated_stall_count');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->after('managed_by');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->after('created_by');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });

        // Extend status enum to include pending_enumeration
        DB::statement("ALTER TABLE markets MODIFY COLUMN status ENUM('pending_enumeration','active','inactive') NOT NULL DEFAULT 'pending_enumeration'");
    }

    public function down(): void
    {
        Schema::table('markets', function (Blueprint $table) {
            $table->dropColumn(['zone', 'boundary_geojson', 'estimated_stall_count', 'enumerated_stall_count', 'created_by', 'verified_by', 'verified_at']);
        });
        DB::statement("ALTER TABLE markets MODIFY COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active'");
    }
};
