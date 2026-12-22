<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('qr_records', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('target_url');
            $table->unsignedBigInteger('max_scans')->nullable()->after('scan_count');
        });
    }

    public function down(): void
    {
        Schema::table('qr_records', function (Blueprint $table) {
            $table->dropColumn(['expires_at', 'max_scans']);
        });
    }
};
