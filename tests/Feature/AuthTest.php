<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_always_assigns_user_role_even_if_admin_is_sent(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Penguji UAS',
            'email' => 'penguji@student.budiluhur.ac.id',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin', // Percobaan privilege escalation (Mass Assignment)
            'nim' => '231150099',
            'prodi' => 'Teknik Informatika',
            'semester' => 5,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.role', 'user')
            ->assertJsonPath('data.email', 'penguji@student.budiluhur.ac.id')
            ->assertJsonStructure(['message', 'token', 'token_type', 'data']);

        $this->assertDatabaseHas('users', [
            'email' => 'penguji@student.budiluhur.ac.id',
            'role' => 'user',
        ]);
        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '231150099',
            'email' => 'penguji@student.budiluhur.ac.id',
        ]);
    }

    public function test_register_validation_returns_422(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'bukan-email',
            'password' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_login_and_logout_revoke_token(): void
    {
        $user = new User([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('Secret123!'),
        ]);
        $user->role = 'admin';
        $user->save();

        $login = $this->postJson('/api/login', [
            'email' => 'admin@test.local',
            'password' => 'Secret123!',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.role', 'admin')
            ->assertJsonStructure(['token', 'token_type', 'data']);

        $token = $login->json('token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@test.local');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout')
            ->assertOk();

        // Reset guard cache agar token yang baru dicabut benar-benar diuji ulang
        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_login_is_rate_limited_with_429(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', [
                'email' => 'nobody@test.local',
                'password' => 'salah',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/login', [
            'email' => 'nobody@test.local',
            'password' => 'salah',
        ])->assertStatus(429);
    }
}
