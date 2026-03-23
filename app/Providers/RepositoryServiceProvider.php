<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\CourseReviewRepositoryInterface;
use App\Repositories\Contracts\InstructorRepositoryInterface;
use App\Repositories\Contracts\InstructorReviewRepositoryInterface;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\CourseRepository;
use App\Repositories\Eloquent\CourseReviewRepository;
use App\Repositories\Eloquent\InstructorRepository;
use App\Repositories\Eloquent\InstructorReviewRepository;
use App\Repositories\Eloquent\LessonRepository;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CourseRepositoryInterface::class, CourseRepository::class);
        $this->app->bind(InstructorRepositoryInterface::class, InstructorRepository::class);
        $this->app->bind(LessonRepositoryInterface::class, LessonRepository::class);
        $this->app->bind(CourseReviewRepositoryInterface::class, CourseReviewRepository::class);
        $this->app->bind(InstructorReviewRepositoryInterface::class, InstructorReviewRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }
}
