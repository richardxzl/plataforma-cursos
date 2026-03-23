<?php

declare(strict_types=1);

use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\InstructorReviewController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api automatically via bootstrap/app.php.
| No authentication required per test specification.
|
*/

// ── Instructors ───────────────────────────────────────────────────────────
Route::apiResource('instructors', InstructorController::class);
Route::get('instructors/{instructor}/rating', [InstructorController::class, 'rating'])
    ->name('instructors.rating');
Route::get('instructors/{instructor}/reviews', [InstructorReviewController::class, 'index'])
    ->name('instructors.reviews.index');
Route::post('instructors/{instructor}/reviews', [InstructorReviewController::class, 'store'])
    ->name('instructors.reviews.store');

// ── Courses ───────────────────────────────────────────────────────────────
// Named routes must be declared BEFORE apiResource to avoid conflicts
Route::get('courses/instructors-list', [CourseController::class, 'instructors'])
    ->name('courses.instructors-list');

Route::apiResource('courses', CourseController::class);

// ── Course sub-resources ──────────────────────────────────────────────────
Route::get('courses/{course}/lessons', [LessonController::class, 'index'])
    ->name('courses.lessons.index');

Route::get('courses/{course}/rating', [CourseController::class, 'rating'])
    ->name('courses.rating');

Route::get('courses/{course}/reviews', [CourseReviewController::class, 'index'])
    ->name('courses.reviews.index');

Route::post('courses/{course}/reviews', [CourseReviewController::class, 'store'])
    ->name('courses.reviews.store');

// ── Lessons ───────────────────────────────────────────────────────────────
Route::apiResource('lessons', LessonController::class)->except('index');

// ── Users ─────────────────────────────────────────────────────────────────
Route::apiResource('users', UserController::class);

// ── Favorites ─────────────────────────────────────────────────────────────
Route::get('users/{user}/favorites', [FavoriteController::class, 'index'])
    ->name('users.favorites.index');

Route::post('users/{user}/favorites/{course}', [FavoriteController::class, 'store'])
    ->name('users.favorites.store');

Route::delete('users/{user}/favorites/{course}', [FavoriteController::class, 'destroy'])
    ->name('users.favorites.destroy');
