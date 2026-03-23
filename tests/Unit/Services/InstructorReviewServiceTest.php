<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\InstructorReview;
use App\Repositories\Contracts\InstructorReviewRepositoryInterface;
use App\Services\InstructorReviewService;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class InstructorReviewServiceTest extends TestCase
{
    private InstructorReviewService $service;

    /** @var InstructorReviewRepositoryInterface&MockObject */
    private InstructorReviewRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(InstructorReviewRepositoryInterface::class);
        $this->service = new InstructorReviewService($this->repository);
    }

    public function test_list_for_instructor_delegates_to_repository(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 15);

        $this->repository
            ->expects($this->once())
            ->method('paginateByInstructor')
            ->with(3, 15)
            ->willReturn($paginator);

        $this->assertSame($paginator, $this->service->listForInstructor(3));
    }

    public function test_create_builds_dto_and_delegates_to_repository(): void
    {
        $review = new InstructorReview();
        $review->rating = 5;

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($this->callback(static fn ($dto): bool => $dto->userId === 1
                && $dto->instructorId === 2
                && $dto->rating === 5
                && $dto->comment === 'Excelente'))
            ->willReturn($review);

        $result = $this->service->create([
            'user_id' => 1,
            'instructor_id' => 2,
            'rating' => 5,
            'comment' => 'Excelente',
        ]);

        $this->assertSame($review, $result);
    }
}
