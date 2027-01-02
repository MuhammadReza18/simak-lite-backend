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

class SecurityAndRbacTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email, string $role = 'user'): User
    {
        $user = new User([
            'name' => ucfirst($role).' User',
            'email' => $email,
            'password' => Hash::make('Password123!'),
        ]);
        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_protected_endpoints_reject_unauthenticated_requests_with_401(): void
    {
        $this->getJson('/api/dashboard')->assertUnauthorized();
        $this->getJson('/api/mahasiswa')->assertUnauthorized();
        $this->getJson('/api/dosen')->assertUnauthorized();
        $this->getJson('/api/matkul')->assertUnauthorized();
        $this->getJson('/api/krs')->assertUnauthorized();
    }

    public function test_user_cannot_access_admin_only_endpoints_returns_403(): void
    {
        $user = $this->makeUser('user@test.local', 'user');
        $dosen = Dosen::create(['nip' => '111', 'nama' => 'Dosen A', 'prodi' => 'TI']);
        $matkul = MataKuliah::create(['dosen_id' => $dosen->id, 'kode' => 'IF101', 'nama' => 'Web', 'sks' => 3]);
        $mhs = Mahasiswa::create([
            'nim' => '10001',
            'nama' => 'Mhs Lain',
            'prodi' => 'TI',
            'semester' => 3,
            'email' => 'lain@test.local',
            'status' => 'aktif',
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/mahasiswa', [])->assertForbidden();
        $this->deleteJson("/api/mahasiswa/{$mhs->id}")->assertForbidden();
        $this->postJson('/api/dosen', [])->assertForbidden();
        $this->putJson("/api/dosen/{$dosen->id}", ['nama' => 'Hack'])->assertForbidden();
        $this->deleteJson("/api/dosen/{$dosen->id}")->assertForbidden();
        $this->postJson('/api/matkul', [])->assertForbidden();
        $this->putJson("/api/matkul/{$matkul->id}", ['nama' => 'Hack'])->assertForbidden();
        $this->deleteJson("/api/matkul/{$matkul->id}")->assertForbidden();
    }

    public function test_idor_protection_prevents_user_accessing_other_students_data_and_krs(): void
    {
        $user1 = $this->makeUser('user1@test.local', 'user');
        $user2 = $this->makeUser('user2@test.local', 'user');

        $mhs1 = Mahasiswa::create([
            'user_id' => $user1->id,
            'nim' => '231150001',
            'nama' => 'Mahasiswa Satu',
            'prodi' => 'TI',
            'semester' => 5,
            'email' => 'mhs1@test.local',
            'status' => 'aktif',
        ]);
        $mhs2 = Mahasiswa::create([
            'user_id' => $user2->id,
            'nim' => '231150002',
            'nama' => 'Mahasiswa Dua',
            'prodi' => 'SI',
            'semester' => 5,
            'email' => 'mhs2@test.local',
            'status' => 'aktif',
        ]);

        $dosen = Dosen::create(['nip' => '222', 'nama' => 'Dosen B', 'prodi' => 'TI']);
        $mk = MataKuliah::create(['dosen_id' => $dosen->id, 'kode' => 'PG184', 'nama' => 'PW Mahir', 'sks' => 3]);

        Sanctum::actingAs($user1);

        // User1 hanya melihat dirinya sendiri pada daftar mahasiswa
        $this->getJson('/api/mahasiswa')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $mhs1->id);

        // User1 tidak boleh melihat/mengubah/mengisi KRS milik User2 (403 IDOR/BOLA)
        $this->getJson("/api/mahasiswa/{$mhs2->id}")->assertForbidden();
        $this->putJson("/api/mahasiswa/{$mhs2->id}", ['nama' => 'Hijack'])->assertForbidden();
        $this->postJson('/api/krs', [
            'mahasiswa_id' => $mhs2->id,
            'mata_kuliah_id' => $mk->id,
        ])->assertForbidden();
        $this->deleteJson("/api/krs/{$mhs2->id}/{$mk->id}")->assertForbidden();
        $this->deleteJson('/api/krs', [
            'mahasiswa_id' => $mhs2->id,
            'mata_kuliah_id' => $mk->id,
        ])->assertForbidden();

        // User1 boleh mengakses & mengisi KRS miliknya sendiri
        $this->getJson("/api/mahasiswa/{$mhs1->id}")->assertOk();
        $this->postJson('/api/krs', [
            'mahasiswa_id' => $mhs1->id,
            'mata_kuliah_id' => $mk->id,
        ])->assertCreated();
    }
}
