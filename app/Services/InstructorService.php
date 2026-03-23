<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\InstructorDTO;
use App\Models\Instructor;
use App\Repositories\Contracts\InstructorRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final class InstructorService
{
    public function __construct(
        private readonly InstructorRepositoryInterface $instructorRepository,
    ) {}

    /** @return LengthAwarePaginator<int, Instructor> */
    public function listLightweight(int $perPage = 100): LengthAwarePaginator
    {
        return $this->instructorRepository->paginateLightweight($perPage);
    }

    public function findOrFail(int $id): Instructor
    {
        $instructor = $this->instructorRepository->findById($id);

        if ($instructor === null) {
            abort(404, 'Instructor not found.');
        }

        return $instructor;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): Instructor
    {
        /** @var array{name: string, email: string, bio?: string|null, avatar_url?: string|null} $data */
        $dto = InstructorDTO::fromArray($data);
        return $this->instructorRepository->create($dto);
    }

    /** @param array<string, mixed> $data */
    public function update(Instructor $instructor, array $data): Instructor
    {
        $merged = array_merge([
            'name'       => $instructor->name,
            'email'      => $instructor->email,
            'bio'        => $instructor->bio,
            'avatar_url' => $instructor->avatar_url,
        ], $data);

        /** @var array{name: string, email: string, bio?: string|null, avatar_url?: string|null} $merged */
        $dto = InstructorDTO::fromArray($merged);
        return $this->instructorRepository->update($instructor, $dto);
    }

    public function delete(Instructor $instructor): bool
    {
        return $this->instructorRepository->delete($instructor);
    }
}
