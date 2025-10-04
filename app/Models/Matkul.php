<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matkul extends Model
{
    protected $table = 'matkul';

    protected $fillable = [
        'kode_matkul',
        'nama_matkul',
        'sks',
    ];

    public function dosen(): BelongsToMany
    {
    return $this->belongsToMany(Dosen::class, 'dosen_matkul', 'matkul_id', 'dosen_id');
    }

    public function mahasiswa(): BelongsToMany
    {
    return $this->belongsToMany(Mahasiswa::class, 'mahasiswa_matkul', 'matkul_id', 'mahasiswa_id');
    }
}
