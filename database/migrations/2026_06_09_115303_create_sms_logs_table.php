<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->string('recipient', 20);
            $table->text('message');
            $table->string('provider', 40)->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('provider_message_id')->nullable();
            $table->string('event_type', 60)->nullable();
            $table->nullableMorphs('notifiable');
            $table->json('provider_response')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('event_type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
    }
};
