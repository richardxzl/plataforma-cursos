<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Services\CourseService;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class CourseServiceTest extends TestCase
{
    private CourseService $service;

    /** @var CourseRepositoryInterface&MockObject */
    private CourseRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(CourseRepositoryInterface::class);
        $this->service = new CourseService($this->repository);
    }

    public function test_list_delegates_to_repository_with_default_per_page(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 15);

        $this->repository
            ->expects($this->once())
            ->method('paginate')
            ->with(15)
            ->willReturn($paginator);

        $result = $this->service->list();

        $this->assertSame($paginator, $result);
    }

    public function test_list_accepts_custom_per_page(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 50);

        $this->repository
            ->expects($this->once())
            ->method('paginate')
            ->with(50)
            ->willReturn($paginator);

        $this->service->list(50);
    }

    public function test_find_or_fail_returns_course_when_found(): void
    {
        $course = new Course();
        $course->id = 1;

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($course);

        $result = $this->service->findOrFail(1);

        $this->assertSame($course, $result);
    }

    public function test_find_or_fail_aborts_when_not_found(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(999)
            ->willReturn(null);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);

        $this->service->findOrFail(999);
    }

    public function test_create_generates_slug_from_title_when_not_provided(): void
    {
        $course = new Course();

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($dto) {
                return $dto->slug === 'introduction-to-php';
            }))
            ->willReturn($course);

        $this->service->create([
            'instructor_id' => 1,
            'title' => 'Introduction to PHP',
        ]);
    }

    public function test_create_uses_provided_slug(): void
    {
        $course = new Course();

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($this->callback(function ($dto) {
                return $dto->slug === 'my-custom-slug';
            }))
            ->willReturn($course);

        $this->service->create([
            'instructor_id' => 1,
            'title' => 'Introduction to PHP',
            'slug' => 'my-custom-slug',
        ]);
    }

    public function test_delete_delegates_to_repository(): void
    {
        $course = new Course();

        $this->repository
            ->expects($this->once())
            ->method('delete')
            ->with($course)
            ->willReturn(true);

        $result = $this->service->delete($course);

        $this->assertTrue($result);
    }
}
