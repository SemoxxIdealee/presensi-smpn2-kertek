<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $fillable = [
        'nama_lengkap', 'nip', 'mata_pelajaran',
        'foto', 'no_hp'
    ];

    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }
}