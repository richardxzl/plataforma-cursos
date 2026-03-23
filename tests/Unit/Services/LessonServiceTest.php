<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Services\LessonService;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class LessonServiceTest extends TestCase
{
    private LessonService $service;

    /** @var LessonRepositoryInterface&MockObject */
    private LessonRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(LessonRepositoryInterface::class);
        $this->service = new LessonService($this->repository);
    }

    public function test_list_for_course_delegates_to_repository(): void
    {
        $collection = new Collection([new Lesson()]);

        $this->repository
            ->expects($this->once())
            ->method('findByCourse')
            ->with(10)
            ->willReturn($collection);

        $this->assertSame($collection, $this->service->listForCourse(10));
    }

    public function test_find_or_fail_returns_lesson_when_found(): void
    {
        $lesson = new Lesson();
        $lesson->id = 4;

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(4)
            ->willReturn($lesson);

        $this->assertSame($lesson, $this->service->findOrFail(4));
    }

    public function test_find_or_fail_aborts_when_missing(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(99)
            ->willReturn(null);

        $this->expectException(HttpException::class);

        $this->service->findOrFail(99);
    }

    public function test_create_builds_dto_and_delegates_to_repository(): void
    {
        $lesson = new Lesson();

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($this->callback(fn ($dto): bool => $dto->courseId === 1
                && $dto->title === 'Intro'
                && $dto->order === 1
                && $dto->durationSeconds === 300))
            ->willReturn($lesson);

        $this->assertSame($lesson, $this->service->create([
            'course_id' => 1,
            'title' => 'Intro',
            'order' => 1,
            'duration_seconds' => 300,
        ]));
    }
}
