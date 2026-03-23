<?php

declare(strict_types=1);

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreInstructorRequest',
    required: ['name', 'email'],
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Ada Lovelace'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ada@plataforma-cursos.com'),
        new OA\Property(property: 'bio', type: 'string', nullable: true, example: 'Especialista en matematicas aplicadas a la computacion.'),
        new OA\Property(property: 'avatar_url', type: 'string', format: 'uri', nullable: true, maxLength: 2048, example: 'https://example.com/avatars/ada-lovelace.jpg'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'UpdateInstructorRequest',
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Ada Lovelace'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'ada@plataforma-cursos.com'),
        new OA\Property(property: 'bio', type: 'string', nullable: true, example: 'Pionera de la programacion moderna.'),
        new OA\Property(property: 'avatar_url', type: 'string', format: 'uri', nullable: true, maxLength: 2048, example: 'https://example.com/avatars/ada-lovelace-updated.jpg'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'StoreCourseRequest',
    required: ['instructor_id', 'title'],
    properties: [
        new OA\Property(property: 'instructor_id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Laravel 12 desde cero'),
        new OA\Property(property: 'slug', type: 'string', maxLength: 255, nullable: true, example: 'laravel-12-desde-cero'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Curso completo para construir APIs y aplicaciones web con Laravel 12.'),
        new OA\Property(property: 'price', type: 'number', format: 'float', nullable: true, example: 49.99),
        new OA\Property(property: 'is_published', type: 'boolean', nullable: true, example: true),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'UpdateCourseRequest',
    properties: [
        new OA\Property(property: 'instructor_id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Laravel 12 avanzado'),
        new OA\Property(property: 'slug', type: 'string', maxLength: 255, example: 'laravel-12-avanzado'),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Version actualizada del curso con testing, colas y despliegue.'),
        new OA\Property(property: 'price', type: 'number', format: 'float', nullable: true, example: 79.99),
        new OA\Property(property: 'is_published', type: 'boolean', example: false),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'StoreCourseReviewRequest',
    required: ['user_id', 'rating'],
    properties: [
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
        new OA\Property(property: 'comment', type: 'string', nullable: true, maxLength: 2000, example: 'Excelente curso, muy claro y practico.'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'StoreInstructorReviewRequest',
    required: ['user_id', 'rating'],
    properties: [
        new OA\Property(property: 'user_id', type: 'integer', example: 1),
        new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
        new OA\Property(property: 'comment', type: 'string', nullable: true, maxLength: 2000, example: 'Gran instructor, explica de forma muy clara.'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'StoreLessonRequest',
    required: ['course_id', 'title', 'order'],
    properties: [
        new OA\Property(property: 'course_id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Introduccion a Laravel'),
        new OA\Property(property: 'order', type: 'integer', minimum: 0, example: 1),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Conceptos base de la leccion.'),
        new OA\Property(property: 'duration_seconds', type: 'integer', nullable: true, minimum: 0, example: 900),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'UpdateLessonRequest',
    properties: [
        new OA\Property(property: 'course_id', type: 'integer', example: 1),
        new OA\Property(property: 'title', type: 'string', maxLength: 255, example: 'Introduccion a Laravel actualizada'),
        new OA\Property(property: 'order', type: 'integer', minimum: 0, example: 2),
        new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Contenido actualizado de la leccion.'),
        new OA\Property(property: 'duration_seconds', type: 'integer', nullable: true, minimum: 0, example: 1200),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'StoreUserRequest',
    required: ['name', 'email', 'password'],
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Grace Hopper'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'grace@plataforma-cursos.com'),
        new OA\Property(property: 'password', type: 'string', minLength: 8, maxLength: 255, example: 'password123'),
    ],
    type: 'object'
)]
#[OA\Schema(
    schema: 'UpdateUserRequest',
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Grace Hopper'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'grace.updated@plataforma-cursos.com'),
        new OA\Property(property: 'password', type: 'string', minLength: 8, maxLength: 255, example: 'newpassword123'),
    ],
    type: 'object'
)]
final class Schemas
{
}
