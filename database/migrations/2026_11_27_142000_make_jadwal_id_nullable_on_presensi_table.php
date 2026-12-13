<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presensi', function (Blueprint $table) {
            $table->dropForeign(['jadwal_id']);
        });

        Schema::table('presensi', function (Blueprint $table) {
            $table->unsignedBigInteger('jadwal_id')->nullable()->change();
            $table->foreign('jadwal_id')->references('id')->on('jadwal_pelajaran')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        // sengaja kosong
    }
};