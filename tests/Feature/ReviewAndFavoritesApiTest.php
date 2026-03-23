<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseReview;
use App\Models\Instructor;
use App\Models\InstructorReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAndFavoritesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_reviews_can_be_created_and_listed(): void
    {
        $user = User::factory()->create();
        $instructor = Instructor::create([
            'name' => 'Instructor Uno',
            'email' => 'reviews-course@example.com',
        ]);

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Curso Reviews',
            'slug' => 'curso-reviews',
            'price' => 20,
            'is_published' => true,
        ]);

        $this->postJson("/api/courses/{$course->id}/reviews", [
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Excelente curso',
        ])
            ->assertCreated()
            ->assertJsonPath('data.comment', 'Excelente curso');

        $this->getJson("/api/courses/{$course->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.rating', 5);
    }

    public function test_duplicate_course_review_for_same_user_is_rejected(): void
    {
        $user = User::factory()->create();
        $instructor = Instructor::create([
            'name' => 'Instructor Dos',
            'email' => 'reviews-duplicate@example.com',
        ]);

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Curso Unico',
            'slug' => 'curso-unico',
            'price' => 15,
            'is_published' => false,
        ]);

        CourseReview::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'rating' => 4,
            'comment' => 'Muy bien',
        ]);

        $this->postJson("/api/courses/{$course->id}/reviews", [
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Otra review',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['user_id']);
    }

    public function test_instructor_reviews_can_be_created_and_listed(): void
    {
        $user = User::factory()->create();
        $instructor = Instructor::create([
            'name' => 'Instructor Tres',
            'email' => 'instructor-reviews@example.com',
        ]);

        $this->postJson("/api/instructors/{$instructor->id}/reviews", [
            'user_id' => $user->id,
            'rating' => 5,
            'comment' => 'Gran instructor',
        ])
            ->assertCreated()
            ->assertJsonPath('data.instructor_id', $instructor->id);

        $this->getJson("/api/instructors/{$instructor->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.comment', 'Gran instructor');
    }

    public function test_user_favorites_can_be_listed(): void
    {
        $user = User::factory()->create();
        $instructor = Instructor::create([
            'name' => 'Instructor Favoritos',
            'email' => 'favoritos@example.com',
        ]);

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Curso Favorito',
            'slug' => 'curso-favorito',
            'price' => 30,
            'is_published' => true,
        ]);

        $this->postJson("/api/users/{$user->id}/favorites/{$course->id}")
            ->assertOk()
            ->assertJson(['message' => 'Course added to favorites.']);

        $this->getJson("/api/users/{$user->id}/favorites")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $course->id);
    }
}
