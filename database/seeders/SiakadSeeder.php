<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;

class SiakadSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seeder Mahasiswa
        $mhs1 = Mahasiswa::create([
            'nim' => '231150001',
            'nama' => 'Muhammad Reza',
            'prodi' => 'Teknik Informatika',
            'semester' => 3,
            'email' => 'reza@student.budiluhur.ac.id',
            'status' => 'aktif'
        ]);

        $mhs2 = Mahasiswa::create([
            'nim' => '231150002',
            'nama' => 'Harpa',
            'prodi' => 'Sistem Informasi',
            'semester' => 5,
            'email' => 'harpa@student.budiluhur.ac.id',
            'status' => 'cuti'
        ]);

        // 2. Seeder Dosen
        $dosen1 = Dosen::create([
            'nip' => '19880101202301',
            'nama' => 'Dr. Andi Saputra, M.Kom.',
            'prodi' => 'Teknik Informatika'
        ]);

        $dosen2 = Dosen::create([
            'nip' => '19900202202302',
            'nama' => 'Siti Rahmawati, M.T.',
            'prodi' => 'Sistem Informasi'
        ]);

        // 3. Seeder Mata Kuliah Terelasi dengan Dosen
        $mk1 = MataKuliah::create([
            'dosen_id' => $dosen1->id,
            'kode' => 'IF101',
            'nama' => 'Pemrograman Web Tingkat Mahir',
            'sks' => 3
        ]);

        $mk2 = MataKuliah::create([
            'dosen_id' => $dosen1->id,
            'kode' => 'IF102',
            'nama' => 'Basis Data Lanjut',
            'sks' => 3
        ]);

        $mk3 = MataKuliah::create([
            'dosen_id' => $dosen2->id,
            'kode' => 'SI201',
            'nama' => 'Analisis Proses Bisnis',
            'sks' => 2
        ]);

        // 4. Relasi Pivot (KRS Mahasiswa mengambil Mata Kuliah)
        // Mahasiswa 1 (Reza) mengambil Pemrograman Web & Basis Data Lanjut
        $mhs1->mataKuliah()->attach([$mk1->id, $mk2->id]);

        // Mahasiswa 2 (Harpa) mengambil Analisis Proses Bisnis
        $mhs2->mataKuliah()->attach([$mk3->id]);
    }
}