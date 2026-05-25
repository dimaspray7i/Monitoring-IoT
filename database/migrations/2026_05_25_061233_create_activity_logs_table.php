<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('activity'); // login, logout, control_relay, update_device, etc
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->json('metadata')->nullable(); // Additional data in JSON
            $table->timestamp('activity_time')->useCurrent();
            $table->timestamps();
            
            $table->index(['user_id', 'activity_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};