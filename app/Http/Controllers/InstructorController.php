<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstructorRequest;
use App\Http\Requests\UpdateInstructorRequest;
use App\Http\Resources\InstructorResource;
use App\Services\InstructorReviewService;
use App\Services\InstructorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Instructors', description: 'Instructor management endpoints')]
class InstructorController extends Controller
{
    public function __construct(
        private readonly InstructorService $instructorService,
        private readonly InstructorReviewService $reviewService,
    ) {}

    #[OA\Get(
        path: '/api/instructors',
        summary: 'List instructors (paginated)',
        tags: ['Instructors'],
        parameters: [
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 100)),
        ],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function index(): AnonymousResourceCollection
    {
        $perPage = min((int) request()->query('per_page', '100'), 500);
        $instructors = $this->instructorService->listLightweight($perPage);
        return InstructorResource::collection($instructors);
    }

    #[OA\Post(
        path: '/api/instructors',
        summary: 'Create a new instructor',
        tags: ['Instructors'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreInstructorRequest')
        ),
        responses: [new OA\Response(response: 201, description: 'Created')]
    )]
    public function store(StoreInstructorRequest $request): JsonResponse
    {
        $instructor = $this->instructorService->create($request->validated());
        return (new InstructorResource($instructor))->response()->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/instructors/{id}',
        summary: 'Get a single instructor',
        tags: ['Instructors'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(int $instructor): JsonResponse
    {
        $model = $this->instructorService->findOrFail($instructor);
        return (new InstructorResource($model))->response();
    }

    #[OA\Get(
        path: '/api/instructors/{id}/rating',
        summary: 'Get average rating for an instructor',
        tags: ['Instructors'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Instructor rating stats'),
            new OA\Response(response: 404, description: 'Instructor not found'),
        ]
    )]
    public function rating(int $instructor): JsonResponse
    {
        $model = $this->instructorService->findOrFail($instructor);

        return response()->json([
            'data' => [
                'instructor_id'           => $model->id,
                'courses_count'           => (int) ($model->courses_count ?? $model->courses()->count()),
                'average_rating'          => $this->reviewService->averageForInstructor($model->id),
                'total_instructor_reviews' => $this->reviewService->countForInstructor($model->id),
            ],
        ]);
    }

    #[OA\Put(
        path: '/api/instructors/{id}',
        summary: 'Update an instructor',
        tags: ['Instructors'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/UpdateInstructorRequest')
        ),
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function update(UpdateInstructorRequest $request, int $instructor): JsonResponse
    {
        $model = $this->instructorService->findOrFail($instructor);
        $updated = $this->instructorService->update($model, $request->validated());
        return (new InstructorResource($updated))->response();
    }

    #[OA\Delete(
        path: '/api/instructors/{id}',
        summary: 'Soft-delete an instructor',
        tags: ['Instructors'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 204, description: 'Deleted')]
    )]
    public function destroy(int $instructor): JsonResponse
    {
        $model = $this->instructorService->findOrFail($instructor);
        $this->instructorService->delete($model);
        return response()->json(null, 204);
    }
}
