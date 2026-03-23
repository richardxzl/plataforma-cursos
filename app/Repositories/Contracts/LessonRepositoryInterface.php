<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\LessonDTO;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Collection;

interface LessonRepositoryInterface
{
    public function findById(int $id): ?Lesson;

    /** @return Collection<int, Lesson> */
    public function findByCourse(int $courseId): Collection;

    public function create(LessonDTO $dto): Lesson;

    public function update(Lesson $lesson, LessonDTO $dto): Lesson;

    public function delete(Lesson $lesson): bool;
}
