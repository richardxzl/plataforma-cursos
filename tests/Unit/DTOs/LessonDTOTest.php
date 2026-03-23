<?php

declare(strict_types=1);

namespace Tests\Unit\DTOs;

use App\DTOs\LessonDTO;
use Tests\TestCase;

class LessonDTOTest extends TestCase
{
    public function test_from_array_maps_all_fields(): void
    {
        $dto = LessonDTO::fromArray([
            'course_id' => 5,
            'title' => 'Primeros pasos',
            'order' => 1,
            'description' => 'Introduccion',
            'duration_seconds' => 900,
        ]);

        $this->assertSame(5, $dto->courseId);
        $this->assertSame('Primeros pasos', $dto->title);
        $this->assertSame(1, $dto->order);
        $this->assertSame('Introduccion', $dto->description);
        $this->assertSame(900, $dto->durationSeconds);
    }

    public function test_optional_fields_can_be_null(): void
    {
        $dto = LessonDTO::fromArray([
            'course_id' => 9,
            'title' => 'Resumen',
            'order' => 2,
        ]);

        $this->assertNull($dto->description);
        $this->assertNull($dto->durationSeconds);
    }

    public function test_to_array_uses_expected_keys(): void
    {
        $dto = new LessonDTO(
            courseId: 7,
            title: 'Testing',
            order: 3,
            description: 'Leccion de testing',
            durationSeconds: 1200,
        );

        $this->assertSame([
            'course_id' => 7,
            'title' => 'Testing',
            'order' => 3,
            'description' => 'Leccion de testing',
            'duration_seconds' => 1200,
        ], $dto->toArray());
    }
}
