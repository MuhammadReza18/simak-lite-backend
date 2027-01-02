<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiakadSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seeder Akun (Admin & User untuk demonstrasi Multi-Role & IDOR/BOLA)
        $admin = User::firstOrNew(['email' => 'admin@simak.budiluhur.ac.id']);
        $admin->forceFill([
            'name' => 'Administrator BAAK',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();

        $userReza = User::firstOrNew(['email' => 'reza@student.budiluhur.ac.id']);
        $userReza->forceFill([
            'name' => 'Muhammad Reza',
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'email_verified_at' => now(),
        ])->save();

        $userHarpa = User::firstOrNew(['email' => 'harpa@student.budiluhur.ac.id']);
        $userHarpa->forceFill([
            'name' => 'Harpa',
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'email_verified_at' => now(),
        ])->save();

        // 2. Seeder Mahasiswa (terhubung ke akun user masing-masing)
        $mhs1 = Mahasiswa::updateOrCreate(
            ['nim' => '231150001'],
            [
                'user_id' => $userReza->id,
                'nama' => 'Muhammad Reza',
                'prodi' => 'Teknik Informatika',
                'semester' => 5,
                'email' => 'reza@student.budiluhur.ac.id',
                'status' => 'aktif',
            ]
        );

        $mhs2 = Mahasiswa::updateOrCreate(
            ['nim' => '231150002'],
            [
                'user_id' => $userHarpa->id,
                'nama' => 'Harpa',
                'prodi' => 'Sistem Informasi',
                'semester' => 5,
                'email' => 'harpa@student.budiluhur.ac.id',
                'status' => 'aktif',
            ]
        );

        $mhs3 = Mahasiswa::updateOrCreate(
            ['nim' => '231150003'],
            [
                'user_id' => null,
                'nama' => 'Budi Santoso',
                'prodi' => 'Teknik Informatika',
                'semester' => 3,
                'email' => 'budi@student.budiluhur.ac.id',
                'status' => 'cuti',
            ]
        );

        // 3. Seeder Dosen
        $dosen1 = Dosen::updateOrCreate(
            ['nip' => '19880101202301'],
            [
                'nama' => 'Dr. Andi Saputra, M.Kom.',
                'prodi' => 'Teknik Informatika',
            ]
        );

        $dosen2 = Dosen::updateOrCreate(
            ['nip' => '19900202202302'],
            [
                'nama' => 'Siti Rahmawati, M.T.',
                'prodi' => 'Sistem Informasi',
            ]
        );

        // 4. Seeder Mata Kuliah Terelasi dengan Dosen
        $mk1 = MataKuliah::updateOrCreate(
            ['kode' => 'PG184'],
            [
                'dosen_id' => $dosen1->id,
                'nama' => 'Pemrograman Web Tingkat Mahir',
                'sks' => 3,
            ]
        );

        $mk2 = MataKuliah::updateOrCreate(
            ['kode' => 'IF102'],
            [
                'dosen_id' => $dosen1->id,
                'nama' => 'Basis Data Lanjut',
                'sks' => 3,
            ]
        );

        $mk3 = MataKuliah::updateOrCreate(
            ['kode' => 'SI201'],
            [
                'dosen_id' => $dosen2->id,
                'nama' => 'Analisis Proses Bisnis',
                'sks' => 2,
            ]
        );

        $mk4 = MataKuliah::updateOrCreate(
            ['kode' => 'IF204'],
            [
                'dosen_id' => $dosen2->id,
                'nama' => 'Keamanan Informasi & Web',
                'sks' => 3,
            ]
        );

        // 5. Relasi Pivot (KRS Mahasiswa mengambil Mata Kuliah)
        $mhs1->mataKuliah()->syncWithoutDetaching([$mk1->id, $mk2->id]);
        $mhs2->mataKuliah()->syncWithoutDetaching([$mk3->id, $mk4->id]);
        $mhs3->mataKuliah()->syncWithoutDetaching([$mk1->id]);
    }
}
