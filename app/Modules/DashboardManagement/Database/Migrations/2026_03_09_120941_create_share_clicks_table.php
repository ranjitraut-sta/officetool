<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('share_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('share_history_id')->constrained('share_history')->cascadeOnDelete();
            $table->string('ip_address')->nullable();
            $table->string('device_type')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('referrer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_clicks');
    }
};
