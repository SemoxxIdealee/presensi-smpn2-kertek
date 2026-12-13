<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('siswa', 'face_descriptor')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->longText('face_descriptor')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('siswa', 'face_descriptor')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropColumn('face_descriptor');
            });
        }
    }
};