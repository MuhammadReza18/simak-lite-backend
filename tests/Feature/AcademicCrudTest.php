<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AcademicCrudTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = new User([
            'name' => 'Admin',
            'email' => 'admin@test.local',
            'password' => Hash::make('Password123!'),
        ]);
        $admin->role = 'admin';
        $admin->save();

        Sanctum::actingAs($admin);

        return $admin;
    }

    public function test_admin_crud_mahasiswa_and_validation_422(): void
    {
        $this->actingAsAdmin();

        // Validasi 422
        $this->postJson('/api/mahasiswa', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nim', 'nama', 'prodi', 'semester', 'email']);

        // Create
        $create = $this->postJson('/api/mahasiswa', [
            'nim' => '231150010',
            'nama' => 'Siti Aminah',
            'prodi' => 'Teknik Informatika',
            'semester' => 4,
            'email' => 'siti@student.budiluhur.ac.id',
            'status' => 'aktif',
        ])->assertCreated()
            ->assertJsonPath('data.nim', '231150010');

        $id = $create->json('data.id');

        // Read + Search + Filter + Pagination structure
        $this->getJson('/api/mahasiswa?search=Siti&status=aktif&per_page=5')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure(['data', 'links', 'meta']);

        // Update
        $this->putJson("/api/mahasiswa/{$id}", [
            'nama' => 'Siti Aminah Updated',
            'status' => 'cuti',
        ])->assertOk()
            ->assertJsonPath('data.nama', 'Siti Aminah Updated')
            ->assertJsonPath('data.status', 'cuti');

        // Delete
        $this->deleteJson("/api/mahasiswa/{$id}")->assertOk();
        $this->assertDatabaseMissing('mahasiswas', ['id' => $id]);
    }

    public function test_admin_crud_dosen_matkul_and_krs(): void
    {
        $this->actingAsAdmin();

        $dosenRes = $this->postJson('/api/dosen', [
            'nip' => '19910101202501',
            'nama' => 'Dr. Budi',
            'prodi' => 'Teknik Informatika',
        ])->assertCreated();
        $dosenId = $dosenRes->json('data.id');

        $mkRes = $this->postJson('/api/matkul', [
            'dosen_id' => $dosenId,
            'kode' => 'PG184',
            'nama' => 'Pemrograman Web Tingkat Mahir',
            'sks' => 3,
        ])->assertCreated();
        $mkId = $mkRes->json('data.id');

        $mhs = Mahasiswa::create([
            'nim' => '231150020',
            'nama' => 'Reza Test',
            'prodi' => 'Teknik Informatika',
            'semester' => 5,
            'email' => 'reza.test@budiluhur.ac.id',
            'status' => 'aktif',
        ]);

        // Enroll KRS
        $this->postJson('/api/krs', [
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mkId,
        ])->assertCreated()
            ->assertJsonPath('data.total_sks', 3);

        // Drop KRS via URL params
        $this->deleteJson("/api/krs/{$mhs->id}/{$mkId}")
            ->assertOk()
            ->assertJsonPath('data.total_sks', 0);

        // Enroll lagi & Drop KRS via body payload (DELETE /api/krs)
        $this->postJson('/api/krs', [
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mkId,
        ])->assertCreated()
            ->assertJsonPath('data.total_sks', 3);

        $this->deleteJson('/api/krs', [
            'mahasiswa_id' => $mhs->id,
            'mata_kuliah_id' => $mkId,
        ])->assertOk()
            ->assertJsonPath('data.total_sks', 0);

        // Check MataKuliah show includes enrolled array for admin
        $this->getJson("/api/matkul/{$mkId}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['id', 'kode', 'nama', 'sks', 'dosen', 'mahasiswas']]);
    }
}
