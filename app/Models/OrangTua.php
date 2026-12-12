<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrangTua extends Model
{
    protected $table = 'orang_tua';

    protected $fillable = [
        'nama_ayah',
        'nama_ibu',
        'nama_wali',
        'pekerjaan',
        'no_hp',
        'alamat',
    ];

    public function calonSiswa()
    {
        return $this->hasMany(CalonSiswa::class, 'orang_tua_id');
    }
}