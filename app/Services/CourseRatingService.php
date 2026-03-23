<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CourseReviewDTO;
use App\Models\CourseReview;
use App\Repositories\Contracts\CourseReviewRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

final class CourseRatingService
{
    public function __construct(
        private readonly CourseReviewRepositoryInterface $reviewRepository,
    ) {}

    /**
     * Calculates the average rating for a given course.
     * Returns 0.0 when there are no reviews.
     */
    public function averageForCourse(int $courseId): float
    {
        return $this->reviewRepository->averageRatingForCourse($courseId);
    }

    /** @return LengthAwarePaginator<int, CourseReview> */
    public function listForCourse(int $courseId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->reviewRepository->paginateByCourse($courseId, $perPage);
    }

    /**
     * Returns the total number of reviews for a course.
     */
    public function countForCourse(int $courseId): int
    {
        return $this->reviewRepository->countForCourse($courseId);
    }

    public function averageForInstructorCourses(int $instructorId): float
    {
        return $this->reviewRepository->averageRatingForInstructorCourses($instructorId);
    }

    public function countForInstructorCourses(int $instructorId): int
    {
        return $this->reviewRepository->countForInstructorCourses($instructorId);
    }

    /**
     * Creates a new review for a course.
     */
    public function addReview(CourseReviewDTO $dto): CourseReview
    {
        return $this->reviewRepository->create($dto);
    }
}
