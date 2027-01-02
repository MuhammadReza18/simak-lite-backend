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
        // Aman dijalankan berulang kali di Railway: tidak menimpa password jika akun sudah ada.
        $admin = User::firstOrNew(['email' => 'admin@simak.budiluhur.ac.id']);
        if (! $admin->exists) {
            $admin->forceFill([
                'name' => 'Administrator BAAK',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ])->save();
        }

        $userReza = User::firstOrNew(['email' => 'reza@student.budiluhur.ac.id']);
        if (! $userReza->exists) {
            $userReza->forceFill([
                'name' => 'Muhammad Reza',
                'password' => Hash::make('User123!'),
                'role' => 'user',
                'email_verified_at' => now(),
            ])->save();
        }

        $userHarpa = User::firstOrNew(['email' => 'harpa@student.budiluhur.ac.id']);
        if (! $userHarpa->exists) {
            $userHarpa->forceFill([
                'name' => 'Harpa',
                'password' => Hash::make('User123!'),
                'role' => 'user',
                'email_verified_at' => now(),
            ])->save();
        }

        // 2. Seeder Mahasiswa (menggunakan firstOrCreate agar edit data di production tidak tertimpa saat redeploy)
        $mhs1 = Mahasiswa::firstOrCreate(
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

        $mhs2 = Mahasiswa::firstOrCreate(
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

        $mhs3 = Mahasiswa::firstOrCreate(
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
        $dosen1 = Dosen::firstOrCreate(
            ['nip' => '19880101202301'],
            [
                'nama' => 'Dr. Andi Saputra, M.Kom.',
                'prodi' => 'Teknik Informatika',
            ]
        );

        $dosen2 = Dosen::firstOrCreate(
            ['nip' => '19900202202302'],
            [
                'nama' => 'Siti Rahmawati, M.T.',
                'prodi' => 'Sistem Informasi',
            ]
        );

        // 4. Seeder Mata Kuliah Terelasi dengan Dosen
        $mk1 = MataKuliah::firstOrCreate(
            ['kode' => 'PG184'],
            [
                'dosen_id' => $dosen1->id,
                'nama' => 'Pemrograman Web Tingkat Mahir',
                'sks' => 3,
            ]
        );

        $mk2 = MataKuliah::firstOrCreate(
            ['kode' => 'IF102'],
            [
                'dosen_id' => $dosen1->id,
                'nama' => 'Basis Data Lanjut',
                'sks' => 3,
            ]
        );

        $mk3 = MataKuliah::firstOrCreate(
            ['kode' => 'SI201'],
            [
                'dosen_id' => $dosen2->id,
                'nama' => 'Analisis Proses Bisnis',
                'sks' => 2,
            ]
        );

        $mk4 = MataKuliah::firstOrCreate(
            ['kode' => 'IF204'],
            [
                'dosen_id' => $dosen2->id,
                'nama' => 'Keamanan Informasi & Web',
                'sks' => 3,
            ]
        );

        // 5. Relasi Pivot (KRS) hanya di-seed saat data mahasiswa pertama kali dibuat
        if ($mhs1->wasRecentlyCreated) {
            $mhs1->mataKuliah()->syncWithoutDetaching([$mk1->id, $mk2->id]);
        }
        if ($mhs2->wasRecentlyCreated) {
            $mhs2->mataKuliah()->syncWithoutDetaching([$mk3->id, $mk4->id]);
        }
        if ($mhs3->wasRecentlyCreated) {
            $mhs3->mataKuliah()->syncWithoutDetaching([$mk1->id]);
        }
    }
}
