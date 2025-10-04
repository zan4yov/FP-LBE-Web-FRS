<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'departemen',
    ];

    public function matkul(): BelongsToMany
    {
        return $this->belongsToMany(Matkul::class, 'dosen_matkul', 'dosen_id', 'matkul_id');
    }
}
