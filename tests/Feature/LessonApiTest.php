<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LessonApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lesson_crud_flow_works(): void
    {
        $instructor = Instructor::create([
            'name' => 'Instructor Uno',
            'email' => 'instructor1@example.com',
        ]);

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'title' => 'Curso Base',
            'slug' => 'curso-base',
            'price' => 10,
            'is_published' => true,
        ]);

        $storeResponse = $this->postJson('/api/lessons', [
            'course_id' => $course->id,
            'title' => 'Leccion 1',
            'order' => 1,
            'description' => 'Introduccion',
            'duration_seconds' => 600,
        ]);

        $storeResponse
            ->assertCreated()
            ->assertJsonPath('data.title', 'Leccion 1');

        $lessonId = (int) $storeResponse->json('data.id');

        $this->getJson("/api/courses/{$course->id}/lessons")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/lessons/{$lessonId}")
            ->assertOk()
            ->assertJsonPath('data.order', 1);

        $this->putJson("/api/lessons/{$lessonId}", [
            'title' => 'Leccion 1 actualizada',
            'order' => 2,
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Leccion 1 actualizada')
            ->assertJsonPath('data.order', 2);

        $this->deleteJson("/api/lessons/{$lessonId}")
            ->assertNoContent();

        $this->assertSoftDeleted('lessons', ['id' => $lessonId]);
    }

    public function test_list_lessons_returns_not_found_for_missing_course(): void
    {
        $this->getJson('/api/courses/999/lessons')
            ->assertNotFound()
            ->assertJson(['message' => 'Course not found.']);
    }
}
