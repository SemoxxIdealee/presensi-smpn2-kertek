<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nama_lengkap', 'nisn', 'nis', 'kelas_id', 'foto', 'jenis_kelamin',
        'status', 'keterangan_status', 'tahun_lulus', 'face_descriptor',
    ];

    protected $hidden = ['face_descriptor'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class);
    }
}