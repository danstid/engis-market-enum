<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('market_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code', 20);
            $table->unsignedSmallInteger('line_number');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['market_id', 'code']);
            $table->unique(['market_id', 'line_number']);
            $table->index('status');
        });

        // MySQL 8 native spatial column with SRID 4326 (NOT NULL required for spatial index)
        DB::statement('ALTER TABLE market_lines ADD COLUMN geometry GEOMETRY NOT NULL SRID 4326 DEFAULT (ST_GeomFromText(\'POINT(7.5248 6.4541)\', 4326))');
        DB::statement('CREATE SPATIAL INDEX market_lines_geometry_idx ON market_lines (geometry)');
    }

    public function down(): void
    {
        Schema::dropIfExists('market_lines');
    }
};
