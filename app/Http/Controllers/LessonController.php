<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Http\Resources\LessonResource;
use App\Services\CourseService;
use App\Services\LessonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Lessons', description: 'Lesson management endpoints')]
class LessonController extends Controller
{
    public function __construct(
        private readonly LessonService $lessonService,
        private readonly CourseService $courseService,
    ) {}

    #[OA\Get(
        path: '/api/courses/{courseId}/lessons',
        summary: 'List lessons for a course',
        tags: ['Lessons'],
        parameters: [new OA\Parameter(name: 'courseId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'List of lessons for the course'),
            new OA\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function index(int $course): AnonymousResourceCollection
    {
        $model = $this->courseService->findOrFail($course);

        return LessonResource::collection(
            $this->lessonService->listForCourse($model->id)
        );
    }

    #[OA\Post(
        path: '/api/lessons',
        summary: 'Create a new lesson',
        tags: ['Lessons'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreLessonRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Lesson created'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreLessonRequest $request): JsonResponse
    {
        $lesson = $this->lessonService->create($request->validated());

        return (new LessonResource($lesson))->response()->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/lessons/{id}',
        summary: 'Get a single lesson',
        tags: ['Lessons'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Lesson detail'),
            new OA\Response(response: 404, description: 'Lesson not found'),
        ]
    )]
    public function show(int $lesson): JsonResponse
    {
        $model = $this->lessonService->findOrFail($lesson);

        return (new LessonResource($model))->response();
    }

    #[OA\Put(
        path: '/api/lessons/{id}',
        summary: 'Update a lesson',
        tags: ['Lessons'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateLessonRequest')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Lesson updated'),
            new OA\Response(response: 404, description: 'Lesson not found'),
        ]
    )]
    public function update(UpdateLessonRequest $request, int $lesson): JsonResponse
    {
        $model = $this->lessonService->findOrFail($lesson);
        $updated = $this->lessonService->update($model, $request->validated());

        return (new LessonResource($updated))->response();
    }

    #[OA\Delete(
        path: '/api/lessons/{id}',
        summary: 'Delete a lesson',
        tags: ['Lessons'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Lesson deleted'),
            new OA\Response(response: 404, description: 'Lesson not found'),
        ]
    )]
    public function destroy(int $lesson): JsonResponse
    {
        $model = $this->lessonService->findOrFail($lesson);
        $this->lessonService->delete($model);

        return response()->json(null, 204);
    }
}
