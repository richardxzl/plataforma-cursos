<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Http\Resources\InstructorResource;
use App\Services\CourseRatingService;
use App\Services\CourseService;
use App\Services\InstructorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Courses', description: 'Course management endpoints')]
class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly InstructorService $instructorService,
        private readonly CourseRatingService $ratingService,
    ) {}

    #[OA\Get(
        path: '/api/courses',
        summary: 'List all courses paginated',
        tags: ['Courses'],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 15)),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated list of courses')]
    )]
    public function index(): AnonymousResourceCollection
    {
        $perPage = (int) request()->query('per_page', '15');
        $courses = $this->courseService->list($perPage);
        return CourseResource::collection($courses);
    }

    #[OA\Post(
        path: '/api/courses',
        summary: 'Create a new course',
        tags: ['Courses'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreCourseRequest')
        ),
        responses: [new OA\Response(response: 201, description: 'Course created')]
    )]
    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = $this->courseService->create($request->validated());
        return (new CourseResource($course))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/courses/{id}',
        summary: 'Get a single course with lessons and instructor',
        tags: ['Courses'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Course detail'),
            new OA\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function show(int $course): JsonResponse
    {
        $model = $this->courseService->findOrFail($course);
        return (new CourseResource($model))->response();
    }

    #[OA\Put(
        path: '/api/courses/{id}',
        summary: 'Update a course',
        tags: ['Courses'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateCourseRequest')
        ),
        responses: [
            new OA\Response(response: 200, description: 'Course updated'),
            new OA\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function update(UpdateCourseRequest $request, int $course): JsonResponse
    {
        $model = $this->courseService->findOrFail($course);
        $updated = $this->courseService->update($model, $request->validated());
        return (new CourseResource($updated))->response();
    }

    #[OA\Delete(
        path: '/api/courses/{id}',
        summary: 'Soft-delete a course',
        tags: ['Courses'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Course deleted'),
            new OA\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function destroy(int $course): JsonResponse
    {
        $model = $this->courseService->findOrFail($course);
        $this->courseService->delete($model);
        return response()->json(null, 204);
    }

    /**
     * Retrieves all instructors registered on the platform.
     * Optimized for millions of records: selects only necessary columns,
     * uses server-side pagination with primary key ordering.
     */
    #[OA\Get(
        path: '/api/courses/instructors-list',
        summary: 'List all instructors — optimized for large datasets',
        tags: ['Courses'],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 100)),
        ],
        responses: [new OA\Response(response: 200, description: 'Paginated list of instructors')]
    )]
    public function instructors(): AnonymousResourceCollection
    {
        $perPage = min((int) request()->query('per_page', '100'), 500);
        $instructors = $this->instructorService->listLightweight($perPage);
        return InstructorResource::collection($instructors);
    }

    /**
     * Returns average rating and review count for a given course.
     * Calculated via CourseRatingService using AVG SQL aggregation.
     */
    #[OA\Get(
        path: '/api/courses/{id}/rating',
        summary: 'Get average rating for a course',
        tags: ['Courses'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'Rating data')]
    )]
    public function rating(int $course): JsonResponse
    {
        $model = $this->courseService->findOrFail($course);

        return response()->json([
            'data' => [
                'course_id'      => $model->id,
                'average_rating' => $this->ratingService->averageForCourse($model->id),
                'total_reviews'  => $this->ratingService->countForCourse($model->id),
            ],
        ]);
    }
}
