<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('siswa', 'qr_code')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropColumn('qr_code');
            });
        }

        Storage::disk('public')->deleteDirectory('qrcodes');
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->string('qr_code')->nullable();
        });
    }
};