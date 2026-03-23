<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\UserDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Pagination\LengthAwarePaginator;

final class UserRepository implements UserRepositoryInterface
{
    public function __construct(private readonly User $model) {}

    public function findById(int $id): ?User
    {
        return $this->model->find($id);
    }

    /** @return LengthAwarePaginator<int, User> */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->latest()
            ->paginate($perPage);
    }

    public function create(UserDTO $dto): User
    {
        return $this->model->create($dto->toArray());
    }

    public function update(User $user, UserDTO $dto): User
    {
        $user->update($dto->toArray());

        return $user->fresh() ?? $user;
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }

    /** @return LengthAwarePaginator<int, \App\Models\Course&object{pivot: Pivot}> */
    public function paginateFavorites(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->favoriteCourses()
            ->with([
                'instructor' => static fn ($query) => $query
                    ->select(['id', 'name', 'email', 'bio', 'avatar_url', 'created_at'])
                    ->withCount('courses')
                    ->withAvg('reviews', 'rating'),
            ])
            ->withCount('lessons')
            ->withAvg('reviews', 'rating')
            ->orderByPivot('created_at', 'desc')
            ->paginate($perPage);
    }
}
