<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('siswa', function (Blueprint $table) {
        $table->enum('status', ['aktif', 'lulus', 'keluar'])
              ->default('aktif')
              ->after('qr_code');
        $table->text('keterangan_status')->nullable()->after('status');
        $table->year('tahun_lulus')->nullable()->after('keterangan_status');
    });
}

public function down(): void
{
    Schema::table('siswa', function (Blueprint $table) {
        $table->dropColumn(['status', 'keterangan_status', 'tahun_lulus']);
    });
}};
