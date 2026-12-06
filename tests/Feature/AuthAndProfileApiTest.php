<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_get_profile_update_formasi_logout_and_delete_account(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@arenaskd.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'formasi_target' => 'umum',
            'device_name' => 'pixel-8',
        ]);

        $registerResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'budi@arenaskd.id')
            ->assertJsonPath('data.user.formasi_target', 'umum')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['token', 'token_type', 'user'],
            ]);

        $token = $registerResponse->json('data.token');

        $this->withToken($token)
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('data.email', 'budi@arenaskd.id');

        $this->withToken($token)
            ->patchJson('/api/profile/formasi', [
                'formasi_target' => 'cumlaude',
            ])
            ->assertOk()
            ->assertJsonPath('data.formasi_target', 'cumlaude');

        $this->assertDatabaseHas('users', [
            'email' => 'budi@arenaskd.id',
            'formasi_target' => 'cumlaude',
        ]);

        // Update nama & formasi via PUT /api/profile
        $this->withToken($token)
            ->putJson('/api/profile', [
                'name' => 'Budi Santoso ASN',
                'formasi_target' => 'umum',
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Budi Santoso ASN')
            ->assertJsonPath('data.formasi_target', 'umum');

        // Ganti kata sandi via PUT /api/profile/password
        $this->withToken($token)
            ->putJson('/api/profile/password', [
                'current_password' => 'password123',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        // Logout mencabut token aktif
        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        // Login ulang dengan sandi baru & verifikasi v1 prefix
        $loginResponse = $this->postJson('/api/v1/auth/login', [
            'email' => 'budi@arenaskd.id',
            'password' => 'newpass1234',
        ]);

        $loginResponse->assertOk()->assertJsonPath('success', true);
        $newToken = $loginResponse->json('data.token');

        // Delete account permanen (syarat Google Play Store)
        $user = User::where('email', 'budi@arenaskd.id')->firstOrFail();
        Sanctum::actingAs($user);

        $this->deleteJson('/api/profile', [
            'password' => 'newpass1234',
        ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertNotEmpty($newToken);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'peserta@arenaskd.id',
            'password' => 'password123',
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'peserta@arenaskd.id',
            'password' => 'salah-password',
        ])
            ->assertStatus(401)
            ->assertJsonPath('success', false);
    }
}
