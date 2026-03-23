<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\CourseDTO;
use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

final class CourseRepository implements CourseRepositoryInterface
{
    public function __construct(private readonly Course $model) {}

    public function findById(int $id): ?Course
    {
        return $this->model
            ->with([
                'instructor' => static fn ($query) => $query
                    ->select(['id', 'name', 'email', 'bio', 'avatar_url', 'created_at'])
                    ->withCount('courses')
                    ->withAvg('reviews', 'rating'),
                'lessons.video',
            ])
            ->withAvg('reviews', 'rating')
            ->find($id);
    }

    /** @return LengthAwarePaginator<int, Course> */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->with([
                'instructor' => static fn ($query) => $query
                    ->select(['id', 'name', 'email', 'bio', 'avatar_url', 'created_at'])
                    ->withCount('courses')
                    ->withAvg('reviews', 'rating'),
            ])
            ->withCount('lessons')
            ->withAvg('reviews', 'rating')
            ->latest()
            ->paginate($perPage);
    }

    public function create(CourseDTO $dto): Course
    {
        return $this->model->create($dto->toArray());
    }

    public function update(Course $course, CourseDTO $dto): Course
    {
        $course->update($dto->toArray());
        return $course->fresh() ?? $course;
    }

    public function delete(Course $course): bool
    {
        return (bool) $course->delete();
    }

    /** @return Collection<int, Course> */
    public function findByInstructor(int $instructorId): Collection
    {
        return $this->model
            ->where('instructor_id', $instructorId)
            ->withCount('lessons')
            ->get();
    }
}
