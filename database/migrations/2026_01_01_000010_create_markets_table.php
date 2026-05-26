<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('markets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->string('lga');
            $table->string('address');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('managed_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('lga');
        });

        // MySQL 8 native spatial column with SRID 4326 (NOT NULL required for spatial index)
        DB::statement('ALTER TABLE markets ADD COLUMN geometry POINT NOT NULL SRID 4326 DEFAULT (ST_GeomFromText(\'POINT(7.5248 6.4541)\', 4326))');
        DB::statement('CREATE SPATIAL INDEX markets_geometry_idx ON markets (geometry)');
    }

    public function down(): void
    {
        Schema::dropIfExists('markets');
    }
};
