<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\LessonDTO;
use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

final class LessonRepository implements LessonRepositoryInterface
{
    public function __construct(private readonly Lesson $model) {}

    public function findById(int $id): ?Lesson
    {
        return $this->model->with('video')->find($id);
    }

    /** @return Collection<int, Lesson> */
    public function findByCourse(int $courseId): Collection
    {
        return $this->model
            ->where('course_id', $courseId)
            ->with('video')
            ->orderBy('order')
            ->get();
    }

    public function create(LessonDTO $dto): Lesson
    {
        return $this->model->create($dto->toArray());
    }

    public function update(Lesson $lesson, LessonDTO $dto): Lesson
    {
        $lesson->update($dto->toArray());
        return $lesson->fresh() ?? $lesson;
    }

    public function delete(Lesson $lesson): bool
    {
        return (bool) $lesson->delete();
    }
}
