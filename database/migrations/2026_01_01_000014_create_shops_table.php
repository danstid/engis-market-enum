<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('shop_number', 50)->unique();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->foreignId('market_line_id')->constrained('market_lines')->cascadeOnDelete();
            $table->foreignId('shop_category_id')->constrained('shop_categories')->cascadeOnDelete();
            $table->string('owner_name');
            $table->string('owner_phone', 20);
            $table->string('owner_email')->nullable();
            $table->string('owner_nin', 20)->nullable();
            $table->string('business_name')->nullable();
            $table->decimal('dimensions_length', 8, 2)->nullable()->comment('metres');
            $table->decimal('dimensions_width', 8, 2)->nullable()->comment('metres');
            $table->string('qr_code_string', 100)->unique()->nullable();
            $table->string('qr_code_path')->nullable();
            $table->date('enumeration_date')->nullable();
            $table->foreignId('enumerator_id')->nullable()->constrained('enumerators')->nullOnDelete();
            $table->enum('status', ['active', 'inactive', 'closed'])->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('owner_phone');
            $table->index('market_id');
            $table->index('market_line_id');
            $table->index('created_at');
        });

        // MySQL 8 native spatial column with SRID 4326 (NOT NULL required for spatial index)
        DB::statement('ALTER TABLE shops ADD COLUMN geometry POINT NOT NULL SRID 4326 DEFAULT (ST_GeomFromText(\'POINT(7.5248 6.4541)\', 4326))');
        DB::statement('CREATE SPATIAL INDEX shops_geometry_idx ON shops (geometry)');
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
