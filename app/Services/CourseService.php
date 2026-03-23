<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CourseDTO;
use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

final class CourseService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
    ) {}

    /** @return LengthAwarePaginator<int, Course> */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->courseRepository->paginate($perPage);
    }

    public function findOrFail(int $id): Course
    {
        $course = $this->courseRepository->findById($id);

        if ($course === null) {
            abort(404, 'Course not found.');
        }

        return $course;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): Course
    {
        $title = is_string($data['title'] ?? null) ? $data['title'] : '';
        $data['slug'] = isset($data['slug']) && is_string($data['slug'])
            ? $data['slug']
            : Str::slug($title);

        /** @var array{instructor_id: int|string, title: string, slug: string, description?: string|null, price?: float|int|string|null, is_published?: bool|int|null} $data */
        $dto = CourseDTO::fromArray($data);
        return $this->courseRepository->create($dto);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(Course $course, array $data): Course
    {
        if (isset($data['title']) && is_string($data['title']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $merged = array_merge([
            'instructor_id' => $course->instructor_id,
            'title'         => $course->title,
            'slug'          => $course->slug,
            'description'   => $course->description,
            'price'         => (float) $course->price,
            'is_published'  => $course->is_published,
        ], $data);

        /** @var array{instructor_id: int|string, title: string, slug: string, description?: string|null, price?: float|int|string|null, is_published?: bool|int|null} $merged */
        $dto = CourseDTO::fromArray($merged);
        return $this->courseRepository->update($course, $dto);
    }

    public function delete(Course $course): bool
    {
        return $this->courseRepository->delete($course);
    }
}
