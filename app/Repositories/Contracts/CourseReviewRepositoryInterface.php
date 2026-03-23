<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\CourseReviewDTO;
use App\Models\CourseReview;
use Illuminate\Pagination\LengthAwarePaginator;

interface CourseReviewRepositoryInterface
{
    public function findById(int $id): ?CourseReview;

    /** @return LengthAwarePaginator<int, CourseReview> */
    public function paginateByCourse(int $courseId, int $perPage = 15): LengthAwarePaginator;

    public function create(CourseReviewDTO $dto): CourseReview;

    public function averageRatingForCourse(int $courseId): float;

    public function countForCourse(int $courseId): int;

    public function averageRatingForInstructorCourses(int $instructorId): float;

    public function countForInstructorCourses(int $instructorId): int;
}
