<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\LessonDTO;
use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

final class LessonService
{
    public function __construct(
        private readonly LessonRepositoryInterface $lessonRepository,
    ) {}

    /** @return Collection<int, Lesson> */
    public function listForCourse(int $courseId): Collection
    {
        return $this->lessonRepository->findByCourse($courseId);
    }

    public function findOrFail(int $id): Lesson
    {
        $lesson = $this->lessonRepository->findById($id);

        if ($lesson === null) {
            abort(404, 'Lesson not found.');
        }

        return $lesson;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): Lesson
    {
        /** @var array{course_id: int|string, title: string, order: int|string, description?: string|null, duration_seconds?: int|string|null} $data */
        $dto = LessonDTO::fromArray($data);

        return $this->lessonRepository->create($dto);
    }

    /** @param array<string, mixed> $data */
    public function update(Lesson $lesson, array $data): Lesson
    {
        $merged = array_merge([
            'course_id'        => $lesson->course_id,
            'title'            => $lesson->title,
            'order'            => $lesson->order,
            'description'      => $lesson->description,
            'duration_seconds' => $lesson->duration_seconds,
        ], $data);

        /** @var array{course_id: int|string, title: string, order: int|string, description?: string|null, duration_seconds?: int|string|null} $merged */
        $dto = LessonDTO::fromArray($merged);

        return $this->lessonRepository->update($lesson, $dto);
    }

    public function delete(Lesson $lesson): bool
    {
        return $this->lessonRepository->delete($lesson);
    }
}
