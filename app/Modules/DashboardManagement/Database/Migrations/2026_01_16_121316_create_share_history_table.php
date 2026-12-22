<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('share_history', function (Blueprint $table) {
            $table->id();

            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();

            $table->string('platform')->nullable(); // whatsapp facebook linkedin
            $table->string('share_token')->unique();

            $table->text('page_url')->nullable();

            $table->integer('click_count')->default(0);

            $table->string('ip_address')->nullable();
            $table->string('device_type')->nullable();
            $table->string('user_agent')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_history');
    }
};
