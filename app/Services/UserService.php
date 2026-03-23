<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\UserDTO;
use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Pagination\LengthAwarePaginator;

final class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    /** @return LengthAwarePaginator<int, User> */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage);
    }

    public function findOrFail(int $id): User
    {
        $user = $this->userRepository->findById($id);

        if ($user === null) {
            abort(404, 'User not found.');
        }

        return $user;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): User
    {
        /** @var array{name: string, email: string, password: string} $data */
        $dto = UserDTO::fromArray($data);

        return $this->userRepository->create($dto);
    }

    /** @param array<string, mixed> $data */
    public function update(User $user, array $data): User
    {
        $merged = array_merge([
            'name'     => $user->name,
            'email'    => $user->email,
            'password' => $data['password'] ?? $user->password,
        ], $data);

        /** @var array{name: string, email: string, password: string} $merged */
        $dto = UserDTO::fromArray($merged);

        return $this->userRepository->update($user, $dto);
    }

    public function delete(User $user): bool
    {
        return $this->userRepository->delete($user);
    }

    /** @return LengthAwarePaginator<int, Course&object{pivot: Pivot}> */
    public function favoriteCourses(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginateFavorites($user, $perPage);
    }
}
