<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\UserDTO;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    /** @return LengthAwarePaginator<int, User> */
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function create(UserDTO $dto): User;

    public function update(User $user, UserDTO $dto): User;

    public function delete(User $user): bool;

    /** @return LengthAwarePaginator<int, Course&object{pivot: Pivot}> */
    public function paginateFavorites(User $user, int $perPage = 15): LengthAwarePaginator;
}
