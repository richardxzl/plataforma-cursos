<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\CourseDTO;
use App\Models\Course;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CourseRepositoryInterface
{
    public function findById(int $id): ?Course;

    /** @return LengthAwarePaginator<int, Course> */
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function create(CourseDTO $dto): Course;

    public function update(Course $course, CourseDTO $dto): Course;

    public function delete(Course $course): bool;

    /** @return Collection<int, Course> */
    public function findByInstructor(int $instructorId): Collection;
}
