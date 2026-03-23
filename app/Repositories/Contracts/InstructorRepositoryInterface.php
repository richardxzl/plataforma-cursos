<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\InstructorDTO;
use App\Models\Instructor;
use Illuminate\Pagination\LengthAwarePaginator;

interface InstructorRepositoryInterface
{
    public function findById(int $id): ?Instructor;

    /** @return LengthAwarePaginator<int, Instructor> */
    public function paginateLightweight(int $perPage = 100): LengthAwarePaginator;

    public function create(InstructorDTO $dto): Instructor;

    public function update(Instructor $instructor, InstructorDTO $dto): Instructor;

    public function delete(Instructor $instructor): bool;
}
