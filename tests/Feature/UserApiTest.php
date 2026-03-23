<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_crud_flow_works(): void
    {
        $storeResponse = $this->postJson('/api/users', [
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'password' => 'password123',
        ]);

        $storeResponse
            ->assertCreated()
            ->assertJsonPath('data.email', 'grace@example.com');

        $userId = (int) $storeResponse->json('data.id');

        $user = User::findOrFail($userId);
        $this->assertTrue(Hash::check('password123', $user->password));

        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/users/{$userId}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Grace Hopper');

        $this->putJson("/api/users/{$userId}", [
            'name' => 'Grace Brewster Hopper',
            'password' => 'newpassword123',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Grace Brewster Hopper');

        $updatedUser = User::findOrFail($userId);
        $this->assertTrue(Hash::check('newpassword123', $updatedUser->password));

        $this->deleteJson("/api/users/{$userId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
