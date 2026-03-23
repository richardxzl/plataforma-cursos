<?php

declare(strict_types=1);

namespace App\DTOs;

final class CourseDTO
{
    public function __construct(
        public readonly int $instructorId,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $description = null,
        public readonly float $price = 0.00,
        public readonly bool $isPublished = false,
    ) {}

    /**
     * @param array{
     *     instructor_id: int|string,
     *     title: string,
     *     slug: string,
     *     description?: string|null,
     *     price?: float|int|string|null,
     *     is_published?: bool|int|null
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            instructorId: (int) $data['instructor_id'],
            title: $data['title'],
            slug: $data['slug'],
            description: isset($data['description']) ? (string) $data['description'] : null,
            price: isset($data['price']) ? (float) $data['price'] : 0.00,
            isPublished: isset($data['is_published']) ? (bool) $data['is_published'] : false,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'instructor_id' => $this->instructorId,
            'title'         => $this->title,
            'slug'          => $this->slug,
            'description'   => $this->description,
            'price'         => $this->price,
            'is_published'  => $this->isPublished,
        ];
    }
}
