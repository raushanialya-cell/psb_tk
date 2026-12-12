<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'no_pendaftaran',
        'calon_siswa_id',
        'periode_id',
        'tanggal_daftar',
        'kelompok',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];

    public function calonSiswa()
    {
        return $this->belongsTo(CalonSiswa::class, 'calon_siswa_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}