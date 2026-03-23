<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Plataforma Cursos API',
    description: 'REST API para gestión de cursos, instructores, lecciones, reseñas y favoritos.',
    contact: new OA\Contact(email: 'dev@plataforma-cursos.com')
)]
#[OA\Server(
    url: '/',
    description: 'Current application origin'
)]
abstract class Controller {}
