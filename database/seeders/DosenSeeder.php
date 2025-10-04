<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dosen::create([
            'nama' => 'Pak Budi',
            'nip' => '123456789',
            'email' => 'budi@example.com',
            'departemen' => 'Informatika'
        ]);

        Dosen::create([
            'nama' => 'Bu Sari',
            'nip' => '987654321',
            'email' => 'sari@example.com',
            'departemen' => 'Sistem Informasi'
        ]);
    }
}

