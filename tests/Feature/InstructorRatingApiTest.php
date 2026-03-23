<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\InstructorReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstructorRatingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_rating_endpoint_returns_instructor_review_stats(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $instructor = Instructor::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada.rating@example.com',
        ]);

        $courseA = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Curso A',
            'slug' => 'curso-a',
            'price' => 10,
            'is_published' => true,
        ]);

        $courseB = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Curso B',
            'slug' => 'curso-b',
            'price' => 20,
            'is_published' => true,
        ]);

        InstructorReview::create([
            'user_id' => $userA->id,
            'instructor_id' => $instructor->id,
            'rating' => 5,
            'comment' => 'Excelente',
        ]);

        InstructorReview::create([
            'user_id' => $userB->id,
            'instructor_id' => $instructor->id,
            'rating' => 3,
            'comment' => 'Bien',
        ]);

        $this->getJson("/api/instructors/{$instructor->id}/rating")
            ->assertOk()
            ->assertJson([
                'data' => [
                    'instructor_id' => $instructor->id,
                    'courses_count' => 2,
                    'average_rating' => 4.0,
                    'total_instructor_reviews' => 2,
                ],
            ]);
    }
}
