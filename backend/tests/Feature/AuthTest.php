<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_login_and_get_token(): void
    {
        $password = 'secret123';

        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt($password),
            'role' => 'ADMIN',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => $password,
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'expires_in',
                'user' => ['id', 'name', 'email', 'role'],
            ]);
    }

    public function test_can_call_me_with_bearer_token(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'STAFF',
        ]);

        $token = auth('api')->login($user);

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'email' => 'user@example.com',
                'role' => 'STAFF',
            ]);
    }

    public function test_staff_cannot_access_admin_route(): void
    {
        Route::prefix('api')
            ->middleware(['api', 'auth:api', 'role:admin'])
            ->get('/reports/revenue', fn () => response()->json(['ok' => true]));

        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => bcrypt('password'),
            'role' => 'STAFF',
        ]);

        $token = auth('api')->login($user);

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/reports/revenue');

        $response->assertStatus(403)
            ->assertJsonFragment([
                'code' => 'FORBIDDEN',
            ]);
    }
}
