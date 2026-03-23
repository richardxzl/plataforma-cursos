<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DTOs\CourseReviewDTO;
use App\Http\Requests\StoreCourseReviewRequest;
use App\Http\Resources\CourseReviewResource;
use App\Services\CourseRatingService;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Reviews', description: 'Course review endpoints')]
class CourseReviewController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService,
        private readonly CourseRatingService $ratingService,
    ) {}

    #[OA\Get(
        path: '/api/courses/{id}/reviews',
        summary: 'List reviews for a course',
        tags: ['Reviews'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 15)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of reviews'),
            new OA\Response(response: 404, description: 'Course not found'),
        ]
    )]
    public function index(int $course): AnonymousResourceCollection
    {
        $model = $this->courseService->findOrFail($course);
        $perPage = (int) request()->query('per_page', '15');

        return CourseReviewResource::collection(
            $this->ratingService->listForCourse($model->id, $perPage)
        );
    }

    #[OA\Post(
        path: '/api/courses/{id}/reviews',
        summary: 'Add a review to a course',
        tags: ['Reviews'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreCourseReviewRequest')
        ),
        responses: [
            new OA\Response(response: 201, description: 'Review created'),
            new OA\Response(response: 404, description: 'Course not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreCourseReviewRequest $request, int $course): JsonResponse
    {
        $model = $this->courseService->findOrFail($course);
        $validated = $request->validated();

        $dto = new CourseReviewDTO(
            userId: $validated['user_id'],
            courseId: $model->id,
            rating: $validated['rating'],
            comment: $validated['comment'] ?? null,
        );

        $review = $this->ratingService->addReview($dto);

        return (new CourseReviewResource($review))->response()->setStatusCode(201);
    }
}
