<?php

declare(strict_types=1);

namespace App\DTOs;

final class InstructorDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $bio = null,
        public readonly ?string $avatarUrl = null,
    ) {}

    /**
     * @param array{
     *     name: string,
     *     email: string,
     *     bio?: string|null,
     *     avatar_url?: string|null
     * } $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            bio: isset($data['bio']) ? (string) $data['bio'] : null,
            avatarUrl: isset($data['avatar_url']) ? (string) $data['avatar_url'] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'name'       => $this->name,
            'email'      => $this->email,
            'bio'        => $this->bio,
            'avatar_url' => $this->avatarUrl,
        ];
    }
}
