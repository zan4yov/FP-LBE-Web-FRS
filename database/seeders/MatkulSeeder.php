<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Matkul;

class MatkulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Matkul::create([
            'kode_matkul' => 'IF101',
            'nama_matkul' => 'Algoritma',
            'sks' => 3,
        ]);

        Matkul::create([
            'kode_matkul' => 'IF102',
            'nama_matkul' => 'Basis Data',
            'sks' => 3,
        ]);
    }
}
