<?php

declare(strict_types=1);

namespace Tests\Unit\DTOs;

use App\DTOs\UserDTO;
use Tests\TestCase;

class UserDTOTest extends TestCase
{
    public function test_from_array_maps_required_fields(): void
    {
        $dto = UserDTO::fromArray([
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'password' => 'password123',
        ]);

        $this->assertSame('Grace Hopper', $dto->name);
        $this->assertSame('grace@example.com', $dto->email);
        $this->assertSame('password123', $dto->password);
    }

    public function test_to_array_returns_expected_structure(): void
    {
        $dto = new UserDTO(
            name: 'Ada Lovelace',
            email: 'ada@example.com',
            password: 'secret123',
        );

        $this->assertSame([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'secret123',
        ], $dto->toArray());
    }
}
