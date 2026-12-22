<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('media_library_settings', function (Blueprint $table) {
            $table->id();

            // All media library config stored
            $table->json('features')->nullable();

            // Optional: if multi-tenant / LMS users system is in place
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // Optional index (if you ever query by JSON keys later in MySQL 8+)
            // $table->index(['id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_library_settings');
    }
};
