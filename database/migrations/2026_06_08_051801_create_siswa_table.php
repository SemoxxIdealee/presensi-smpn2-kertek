<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('siswa', function (Blueprint $table) {
        $table->id();
        $table->string('nama_lengkap');
        $table->string('nisn', 20)->unique();
        $table->string('nis', 20)->unique()->nullable();
        $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
        $table->string('foto')->nullable();
        $table->string('qr_code')->nullable(); // path file QR code
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
