<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login(): void
    {
        User::create([
            'name' => 'Client User',
            'email' => 'client2@test.com',
            'password' => Hash::make('123456'),
            'role' => 'client',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'client2@test.com',
            'password' => '123456',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'email', 'role'],
            ]);
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/auth/me')
            ->assertUnauthorized();
    }
}