<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('relay_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('relay_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('action', ['on', 'off']);
            $table->string('source')->default('manual'); // manual, automation, api
            $table->timestamp('action_time')->useCurrent();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['relay_id', 'action_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('relay_logs');
    }
};