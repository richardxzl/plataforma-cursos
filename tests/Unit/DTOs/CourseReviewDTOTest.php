<?php

declare(strict_types=1);

namespace Tests\Unit\DTOs;

use App\DTOs\CourseReviewDTO;
use Tests\TestCase;

class CourseReviewDTOTest extends TestCase
{
    public function test_from_array_maps_all_fields(): void
    {
        $data = [
            'user_id' => 1,
            'course_id' => 5,
            'rating' => 4,
            'comment' => 'Great course!',
        ];

        $dto = CourseReviewDTO::fromArray($data);

        $this->assertSame(1, $dto->userId);
        $this->assertSame(5, $dto->courseId);
        $this->assertSame(4, $dto->rating);
        $this->assertSame('Great course!', $dto->comment);
    }

    public function test_comment_is_nullable(): void
    {
        $data = [
            'user_id' => 2,
            'course_id' => 3,
            'rating' => 5,
        ];

        $dto = CourseReviewDTO::fromArray($data);

        $this->assertNull($dto->comment);
    }

    public function test_to_array_returns_correct_structure(): void
    {
        $dto = new CourseReviewDTO(
            userId: 10,
            courseId: 20,
            rating: 3,
            comment: 'Average',
        );

        $array = $dto->toArray();

        $this->assertSame([
            'user_id' => 10,
            'course_id' => 20,
            'rating' => 3,
            'comment' => 'Average',
        ], $array);
    }

    public function test_rating_is_cast_to_integer(): void
    {
        $data = [
            'user_id' => 1,
            'course_id' => 1,
            'rating' => '5',
        ];

        $dto = CourseReviewDTO::fromArray($data);

        $this->assertIsInt($dto->rating);
        $this->assertSame(5, $dto->rating);
    }
}
