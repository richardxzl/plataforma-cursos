<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\UserService;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Resources\CourseResource;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Favorites', description: 'Favorite course endpoints')]
class FavoriteController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly UserService $userService,
    ) {}

    #[OA\Get(
        path: '/api/users/{userId}/favorites',
        summary: 'List favorite courses for a user',
        tags: ['Favorites'],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of favorite courses'),
            new OA\Response(response: 404, description: 'User not found'),
        ]
    )]
    public function index(int $userId): AnonymousResourceCollection
    {
        $user = $this->userService->findOrFail($userId);
        $perPage = (int) request()->query('per_page', '15');

        return CourseResource::collection($this->userService->favoriteCourses($user, $perPage));
    }

    #[OA\Post(
        path: '/api/users/{userId}/favorites/{courseId}',
        summary: 'Mark a course as favorite',
        tags: ['Favorites'],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'courseId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [new OA\Response(response: 200, description: 'Added to favorites')]
    )]
    public function store(int $userId, int $courseId): JsonResponse
    {
        $user   = $this->userService->findOrFail($userId);
        $course = $this->courseService->findOrFail($courseId);

        // syncWithoutDetaching is idempotent: no error if already favorited
        $user->favoriteCourses()->syncWithoutDetaching([$course->id]);

        return response()->json(['message' => 'Course added to favorites.']);
    }

    #[OA\Delete(
        path: '/api/users/{userId}/favorites/{courseId}',
        summary: 'Remove a course from favorites',
        tags: ['Favorites'],
        parameters: [
            new OA\Parameter(name: 'userId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'courseId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [new OA\Response(response: 200, description: 'Removed from favorites')]
    )]
    public function destroy(int $userId, int $courseId): JsonResponse
    {
        $user   = $this->userService->findOrFail($userId);
        $course = $this->courseService->findOrFail($courseId);

        $user->favoriteCourses()->detach($course->id);

        return response()->json(['message' => 'Course removed from favorites.']);
    }
}
