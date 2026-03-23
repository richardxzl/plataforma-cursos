<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\InstructorDTO;
use App\Models\Instructor;
use App\Repositories\Contracts\InstructorRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final class InstructorRepository implements InstructorRepositoryInterface
{
    public function __construct(private readonly Instructor $model) {}

    public function findById(int $id): ?Instructor
    {
        return $this->model
            ->withCount('courses')
            ->withAvg('reviews', 'rating')
            ->find($id);
    }

    /**
     * Returns lightweight paginated instructors (only id, name, email, avatar_url).
     * Optimized for large datasets: selects minimal columns, orders by primary key.
     *
     * @return LengthAwarePaginator<int, Instructor>
     */
    public function paginateLightweight(int $perPage = 100): LengthAwarePaginator
    {
        return $this->model
            ->select(['id', 'name', 'email', 'avatar_url'])
            ->withCount('courses')
            ->withAvg('reviews', 'rating')
            ->orderBy('id')
            ->paginate($perPage);
    }

    public function create(InstructorDTO $dto): Instructor
    {
        return $this->model->create($dto->toArray());
    }

    public function update(Instructor $instructor, InstructorDTO $dto): Instructor
    {
        $instructor->update($dto->toArray());
        return $instructor->fresh() ?? $instructor;
    }

    public function delete(Instructor $instructor): bool
    {
        return (bool) $instructor->delete();
    }
}
