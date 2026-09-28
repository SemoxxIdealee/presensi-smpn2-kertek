<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('guru', function (Blueprint $table) {
        $table->id();
        $table->string('nama_lengkap');
        $table->string('nip', 30)->unique()->nullable();
        $table->string('mata_pelajaran');
        $table->string('foto')->nullable();
        $table->string('no_hp')->nullable();
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};
