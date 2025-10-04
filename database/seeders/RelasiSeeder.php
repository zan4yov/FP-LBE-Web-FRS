<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Matkul;

class RelasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $dosen1 = Dosen::first();
        $dosen2 = Dosen::skip(1)->first();

        $mhs1 = Mahasiswa::first();
        $mhs2 = Mahasiswa::skip(1)->first();

        $mk1 = Matkul::first();
        $mk2 = Matkul::skip(1)->first();

        // Relasi Dosen ↔ Matkul
        $dosen1->matkul()->attach([$mk1->id, $mk2->id]);
        $dosen2->matkul()->attach([$mk2->id]);

        // Relasi Mahasiswa ↔ Matkul
        $mhs1->matkul()->attach([$mk1->id, $mk2->id]);
        $mhs2->matkul()->attach([$mk2->id]);
    }
}
