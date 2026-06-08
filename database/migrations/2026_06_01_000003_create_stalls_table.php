<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stalls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained()->cascadeOnDelete();
            $table->foreignId('market_line_id')->constrained('market_lines')->cascadeOnDelete();

            // Identity
            $table->string('stall_number', 30)->comment('e.g. A-001, unique per market');
            $table->string('qr_code_string', 100)->unique()->nullable();
            $table->string('barcode_string', 100)->unique()->nullable();

            // Dimensions
            $table->decimal('dimensions_length', 8, 2)->nullable();
            $table->decimal('dimensions_width', 8, 2)->nullable();
            $table->string('dimensions_unit', 10)->default('metres');

            // Business
            $table->string('business_category', 100)->nullable();
            $table->enum('rent_tier', ['standard', 'premium', 'corner'])->default('standard');
            $table->decimal('annual_rent_amount', 12, 2)->default(0);

            // Lessee
            $table->string('lessee_name')->nullable();
            $table->string('lessee_phone', 20)->nullable();
            $table->string('lessee_email')->nullable();

            // Status
            $table->enum('operational_status', ['active', 'vacant', 'under_renovation', 'closed'])->default('vacant');
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('pending');

            // Media
            $table->json('media_photos')->nullable()->comment('Array of storage paths');

            // Enumeration
            $table->foreignId('enumerated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('enumerated_at')->nullable();

            // Offline sync
            $table->string('client_uuid', 100)->unique()->nullable()->comment('Client-side UUID for idempotency');
            $table->string('sync_batch_id', 100)->nullable();
            $table->timestamp('client_timestamp')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['market_id', 'stall_number']);
            $table->index('operational_status');
            $table->index('verification_status');
            $table->index('market_id');
            $table->index('market_line_id');
            $table->index('lessee_phone');
        });

        // GPS as separate float columns (simpler than spatial for stalls)
        Schema::table('stalls', function (Blueprint $table) {
            $table->decimal('gps_lat', 10, 7)->nullable()->after('barcode_string');
            $table->decimal('gps_lng', 10, 7)->nullable()->after('gps_lat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stalls');
    }
};
