<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstructorReviewRequest;
use App\Http\Resources\InstructorReviewResource;
use App\Services\InstructorReviewService;
use App\Services\InstructorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Instructor Reviews', description: 'Instructor review endpoints')]
class InstructorReviewController extends Controller
{
    public function __construct(
        private readonly InstructorService $instructorService,
        private readonly InstructorReviewService $reviewService,
    ) {}

    #[OA\Get(
        path: '/api/instructors/{id}/reviews',
        summary: 'List reviews for an instructor',
        tags: ['Instructor Reviews'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of instructor reviews'),
            new OA\Response(response: 404, description: 'Instructor not found'),
        ]
    )]
    public function index(int $instructor): AnonymousResourceCollection
    {
        $model = $this->instructorService->findOrFail($instructor);
        $perPage = (int) request()->query('per_page', '15');

        return InstructorReviewResource::collection(
            $this->reviewService->listForInstructor($model->id, $perPage)
        );
    }

    #[OA\Post(
        path: '/api/instructors/{id}/reviews',
        summary: 'Add a review to an instructor',
        tags: ['Instructor Reviews'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreInstructorReviewRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Instructor review created'),
            new OA\Response(response: 404, description: 'Instructor not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreInstructorReviewRequest $request, int $instructor): JsonResponse
    {
        $model = $this->instructorService->findOrFail($instructor);
        $validated = $request->validated();
        $validated['instructor_id'] = $model->id;

        $review = $this->reviewService->create($validated);

        return (new InstructorReviewResource($review))->response()->setStatusCode(201);
    }
}
