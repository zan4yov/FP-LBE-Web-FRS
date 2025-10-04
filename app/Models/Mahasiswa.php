<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'nama',
        'nim',
        'email',
        'jurusan',
    ];

    public function matkul()
    {
        return $this->belongsToMany(Matkul::class, 'mahasiswa_matkul', 'mahasiswa_id', 'matkul_id');
    }
}
