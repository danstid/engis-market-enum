<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imerms_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('user_type', 50)->comment('App\\Models\\User, App\\Models\\Shop, etc.');
            $table->unsignedBigInteger('user_id');
            $table->enum('type', ['sms', 'email', 'push'])->default('sms');
            $table->string('title');
            $table->text('message');
            $table->string('event_type', 60)->nullable()->comment('bill_generated, payment_confirmed, etc.');
            $table->json('meta')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('provider_ref')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['user_type', 'user_id']);
            $table->index('status');
            $table->index('sent_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imerms_notifications');
    }
};
