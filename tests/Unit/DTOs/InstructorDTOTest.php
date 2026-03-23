<?php

declare(strict_types=1);

namespace Tests\Unit\DTOs;

use App\DTOs\InstructorDTO;
use Tests\TestCase;

class InstructorDTOTest extends TestCase
{
    public function test_from_array_creates_dto_with_required_fields(): void
    {
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ];

        $dto = InstructorDTO::fromArray($data);

        $this->assertSame('John Doe', $dto->name);
        $this->assertSame('john@example.com', $dto->email);
        $this->assertNull($dto->bio);
        $this->assertNull($dto->avatarUrl);
    }

    public function test_from_array_maps_all_fields(): void
    {
        $data = [
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'bio' => 'Expert developer',
            'avatar_url' => 'https://example.com/avatar.jpg',
        ];

        $dto = InstructorDTO::fromArray($data);

        $this->assertSame('Jane Smith', $dto->name);
        $this->assertSame('Expert developer', $dto->bio);
        $this->assertSame('https://example.com/avatar.jpg', $dto->avatarUrl);
    }

    public function test_to_array_uses_snake_case_keys(): void
    {
        $dto = new InstructorDTO(
            name: 'Test User',
            email: 'test@test.com',
            bio: null,
            avatarUrl: 'https://cdn.example.com/img.png',
        );

        $array = $dto->toArray();

        $this->assertArrayHasKey('avatar_url', $array);
        $this->assertArrayNotHasKey('avatarUrl', $array);
        $this->assertSame('https://cdn.example.com/img.png', $array['avatar_url']);
    }
}
