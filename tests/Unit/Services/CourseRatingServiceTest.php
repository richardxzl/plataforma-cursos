<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\DTOs\CourseReviewDTO;
use App\Models\CourseReview;
use App\Repositories\Contracts\CourseReviewRepositoryInterface;
use App\Services\CourseRatingService;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class CourseRatingServiceTest extends TestCase
{
    private CourseRatingService $service;

    /** @var CourseReviewRepositoryInterface&MockObject */
    private CourseReviewRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(CourseReviewRepositoryInterface::class);
        $this->service = new CourseRatingService($this->repository);
    }

    public function test_average_for_course_returns_float(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('averageRatingForCourse')
            ->with(1)
            ->willReturn(4.25);

        $result = $this->service->averageForCourse(1);

        $this->assertSame(4.25, $result);
    }

    public function test_average_for_course_returns_zero_when_no_reviews(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('averageRatingForCourse')
            ->with(42)
            ->willReturn(0.0);

        $result = $this->service->averageForCourse(42);

        $this->assertSame(0.0, $result);
    }

    public function test_count_for_course_returns_integer(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('countForCourse')
            ->with(5)
            ->willReturn(120);

        $result = $this->service->countForCourse(5);

        $this->assertSame(120, $result);
    }

    public function test_add_review_delegates_to_repository(): void
    {
        $dto = new CourseReviewDTO(
            userId: 1,
            courseId: 2,
            rating: 5,
            comment: 'Excellent course!'
        );

        $review = new CourseReview();
        $review->id = 1;
        $review->user_id = 1;
        $review->course_id = 2;
        $review->rating = 5;
        $review->comment = 'Excellent course!';

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($dto)
            ->willReturn($review);

        $result = $this->service->addReview($dto);

        $this->assertSame($review, $result);
        $this->assertSame(5, $result->rating);
    }

    public function test_add_review_without_comment(): void
    {
        $dto = new CourseReviewDTO(
            userId: 3,
            courseId: 7,
            rating: 3,
        );

        $review = new CourseReview();
        $review->rating = 3;
        $review->comment = null;

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($dto)
            ->willReturn($review);

        $result = $this->service->addReview($dto);

        $this->assertNull($result->comment);
    }
}
