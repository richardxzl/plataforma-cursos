<?php

declare(strict_types=1);

namespace Tests\Unit\DTOs;

use App\DTOs\CourseDTO;
use Tests\TestCase;

class CourseDTOTest extends TestCase
{
    public function test_from_array_creates_dto_with_all_fields(): void
    {
        $data = [
            'instructor_id' => 1,
            'title' => 'Advanced Laravel',
            'slug' => 'advanced-laravel',
            'description' => 'Deep dive into Laravel',
            'price' => 49.99,
            'is_published' => true,
        ];

        $dto = CourseDTO::fromArray($data);

        $this->assertSame(1, $dto->instructorId);
        $this->assertSame('Advanced Laravel', $dto->title);
        $this->assertSame('advanced-laravel', $dto->slug);
        $this->assertSame('Deep dive into Laravel', $dto->description);
        $this->assertSame(49.99, $dto->price);
        $this->assertTrue($dto->isPublished);
    }

    public function test_from_array_applies_defaults_for_optional_fields(): void
    {
        $data = [
            'instructor_id' => 2,
            'title' => 'PHP Basics',
            'slug' => 'php-basics',
        ];

        $dto = CourseDTO::fromArray($data);

        $this->assertNull($dto->description);
        $this->assertSame(0.00, $dto->price);
        $this->assertFalse($dto->isPublished);
    }

    public function test_to_array_returns_correct_keys(): void
    {
        $dto = new CourseDTO(
            instructorId: 1,
            title: 'Test Course',
            slug: 'test-course',
            description: 'A test',
            price: 19.99,
            isPublished: false,
        );

        $array = $dto->toArray();

        $this->assertArrayHasKey('instructor_id', $array);
        $this->assertArrayHasKey('title', $array);
        $this->assertArrayHasKey('slug', $array);
        $this->assertArrayHasKey('description', $array);
        $this->assertArrayHasKey('price', $array);
        $this->assertArrayHasKey('is_published', $array);
    }

    public function test_to_array_maps_camel_to_snake_case(): void
    {
        $dto = new CourseDTO(
            instructorId: 5,
            title: 'Test',
            slug: 'test',
            isPublished: true,
        );

        $array = $dto->toArray();

        $this->assertSame(5, $array['instructor_id']);
        $this->assertTrue($array['is_published']);
    }

    public function test_dto_is_immutable(): void
    {
        $dto = new CourseDTO(
            instructorId: 1,
            title: 'Test',
            slug: 'test',
        );

        // Readonly properties cannot be modified after construction
        $this->expectException(\Error::class);

        /** @phpstan-ignore-next-line */
        $dto->instructorId = 99;
    }
}
