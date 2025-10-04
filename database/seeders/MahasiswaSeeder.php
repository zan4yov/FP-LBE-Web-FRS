<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Andi',
            'nim' => '202301001',
            'email' => 'andi@example.com',
            'jurusan' => 'Informatika'
        ]);

        Mahasiswa::create([
            'nama' => 'Budi',
            'nim' => '202301002',
            'email' => 'budi@example.com',
            'jurusan' => 'Sistem Informasi'
        ]);
    }
}
