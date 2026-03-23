<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Pagination\LengthAwarePaginator;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    private UserService $service;

    /** @var UserRepositoryInterface&MockObject */
    private UserRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(UserRepositoryInterface::class);
        $this->service = new UserService($this->repository);
    }

    public function test_list_delegates_to_repository(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 15);

        $this->repository
            ->expects($this->once())
            ->method('paginate')
            ->with(15)
            ->willReturn($paginator);

        $this->assertSame($paginator, $this->service->list());
    }

    public function test_find_or_fail_returns_user_when_found(): void
    {
        $user = new User();
        $user->id = 3;

        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(3)
            ->willReturn($user);

        $this->assertSame($user, $this->service->findOrFail(3));
    }

    public function test_find_or_fail_aborts_when_missing(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('findById')
            ->with(404)
            ->willReturn(null);

        $this->expectException(HttpException::class);

        $this->service->findOrFail(404);
    }

    public function test_create_builds_dto_and_delegates_to_repository(): void
    {
        $user = new User();

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with($this->callback(fn ($dto): bool => $dto->name === 'Ada'
                && $dto->email === 'ada@example.com'
                && $dto->password === 'password123'))
            ->willReturn($user);

        $this->assertSame($user, $this->service->create([
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'password' => 'password123',
        ]));
    }
}
