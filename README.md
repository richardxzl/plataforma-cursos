# Plataforma Cursos — API REST

API REST para la gestión de una plataforma de cursos en línea. Desarrollada con **Laravel 12**, **PostgreSQL 16** y arquitectura limpia con Repository Pattern, DTOs y Services.

---

## Índice

- [Requisitos](#requisitos)
- [Instalación con Docker](#instalación-con-docker)
- [Instalación local](#instalación-local)
- [Variables de entorno](#variables-de-entorno)
- [Arquitectura](#arquitectura)
- [Endpoints de la API](#endpoints-de-la-api)
- [Documentación Swagger](#documentación-swagger)
- [Tests unitarios](#tests-unitarios)
- [Análisis estático PHPStan](#análisis-estático-phpstan)
- [Decisiones técnicas relevantes](#decisiones-técnicas-relevantes)
- [Estructura del proyecto](#estructura-del-proyecto)

---

## Requisitos

| Herramienta | Versión mínima |
|---|---|
| Docker | 24+ |
| Docker Compose | 2.20+ |
| PHP (local) | 8.3 |
| Composer (local) | 2.x |
| PostgreSQL (local) | 16 |

---

## Instalación con Docker

```bash
# 1. Clonar el repositorio
git clone <repo-url> plataforma-cursos
cd plataforma-cursos

# 2. Copiar variables de entorno
cp .env.example .env

# 3. Levantar los contenedores
docker compose up -d --build

# 4. Instalar dependencias PHP
docker compose exec app composer install

# 5. Generar clave de aplicación
docker compose exec app php artisan key:generate

# 6. Ejecutar migraciones
docker compose exec app php artisan migrate

# 7. (Opcional) Generar documentación Swagger
docker compose exec app php artisan l5-swagger:generate
```

La API estará disponible Swagger UI en: **http://localhost:8000/api/documentation**

---

## Instalación local

```bash
# 1. Instalar dependencias
composer install

# 2. Copiar y configurar .env
cp .env.example .env
# Editar DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 3. Generar clave
php artisan key:generate

# 4. Ejecutar migraciones
php artisan migrate

# 5. Levantar servidor
php artisan serve
```

---

## Variables de entorno

```env
APP_NAME="Plataforma Cursos"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=pgsql          # 'pgsql' en Docker, '127.0.0.1' en local
DB_PORT=5432
DB_DATABASE=plataforma_cursos
DB_USERNAME=postgres
DB_PASSWORD=secret

# Swagger
L5_SWAGGER_GENERATE_ALWAYS=true
```

---

## Arquitectura

El proyecto sigue una arquitectura en capas con los principios SOLID:

```
Request → FormRequest → Controller → Service → Repository → Model → PostgreSQL
                                         ↑
                                        DTO
```

### Capas

| Capa | Responsabilidad |
|---|---|
| **Controller** | Recibe HTTP, delega al Service, devuelve Resource |
| **Service** | Lógica de negocio, orquestación |
| **Repository** | Acceso a datos, toda query está aquí |
| **DTO** | Transferencia tipada e inmutable entre capas |
| **FormRequest** | Validación de entrada HTTP |
| **Resource** | Serialización de la respuesta |

Ver documentación completa en [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

---

## Endpoints de la API

### Cursos

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/courses` | Listar cursos paginados |
| POST | `/api/courses` | Crear curso |
| GET | `/api/courses/{id}` | Obtener curso |
| PUT/PATCH | `/api/courses/{id}` | Actualizar curso |
| DELETE | `/api/courses/{id}` | Eliminar curso (soft delete) |
| GET | `/api/courses/instructors-list` | **Todos los instructores (optimizado)** |
| GET | `/api/courses/{id}/lessons` | Listar lecciones del curso |
| GET | `/api/courses/{id}/rating` | Rating promedio del curso |
| GET | `/api/courses/{id}/reviews` | Listar reseñas del curso |
| POST | `/api/courses/{id}/reviews` | Añadir reseña a curso |

### Instructores

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/instructors` | Listar instructores |
| POST | `/api/instructors` | Crear instructor |
| GET | `/api/instructors/{id}` | Obtener instructor |
| PUT/PATCH | `/api/instructors/{id}` | Actualizar instructor |
| DELETE | `/api/instructors/{id}` | Eliminar instructor |
| GET | `/api/instructors/{id}/rating` | Rating promedio del instructor |
| GET | `/api/instructors/{id}/reviews` | Listar reseñas del instructor |
| POST | `/api/instructors/{id}/reviews` | Añadir reseña al instructor |

### Lecciones

| Método | Endpoint | Descripción |
|---|---|---|
| POST | `/api/lessons` | Crear lección |
| GET | `/api/lessons/{id}` | Obtener lección |
| PUT/PATCH | `/api/lessons/{id}` | Actualizar lección |
| DELETE | `/api/lessons/{id}` | Eliminar lección (soft delete) |

### Usuarios

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/users` | Listar usuarios paginados |
| POST | `/api/users` | Crear usuario |
| GET | `/api/users/{id}` | Obtener usuario |
| PUT/PATCH | `/api/users/{id}` | Actualizar usuario |
| DELETE | `/api/users/{id}` | Eliminar usuario |

### Favoritos

| Método | Endpoint | Descripción |
|---|---|---|
| GET | `/api/users/{userId}/favorites` | Listar cursos favoritos del usuario |
| POST | `/api/users/{userId}/favorites/{courseId}` | Marcar favorito |
| DELETE | `/api/users/{userId}/favorites/{courseId}` | Quitar favorito |

### Notas

- Swagger agrega además rutas auxiliares de documentación como `/api/documentation` y `/docs?api-docs.json`.
- Las operaciones `PUT/PATCH` comparten controlador y validación parcial.
- En total, la aplicación expone 30 endpoints funcionales de negocio más las rutas auxiliares de Swagger.

---

## Documentación Swagger

La documentación interactiva se genera automáticamente a partir de atributos PHP `#[OA\...]` en los controladores.

```bash
# Regenerar manualmente
php artisan l5-swagger:generate

# Acceder a la UI
http://localhost:8000/api/documentation
```

---

## Tests unitarios

Los tests están en `tests/Unit/` y cubren:

| Test | Qué verifica |
|---|---|
| `CourseRatingServiceTest` | Cálculo de rating, conteo, delegación al repositorio |
| `CourseServiceTest` | CRUD, auto-slug, 404 handling, delegación |
| `LessonServiceTest` | CRUD y delegación de lecciones |
| `UserServiceTest` | CRUD y delegación de usuarios |
| `InstructorReviewServiceTest` | Gestión y agregados de reviews de instructores |
| `CourseDTOTest` | Mapeo array→DTO, DTO→array, inmutabilidad |
| `InstructorDTOTest` | Snake_case ↔ camelCase, valores opcionales |
| `LessonDTOTest` | Mapeo y serialización de lecciones |
| `UserDTOTest` | Mapeo y serialización de usuarios |
| `CourseReviewDTOTest` | Casting de tipos, nullables |

Y en `tests/Feature/` se cubren:

- CRUD de usuarios
- CRUD de lessons
- reviews de cursos e instructores
- favoritos de usuarios
- errores JSON en endpoints `/api/*`
- endpoint de rating de instructores

### Ejecutar tests

```bash
# Todos los tests
php artisan test

# Solo unitarios
php artisan test --testsuite=Unit

# En Docker
docker compose exec app php artisan test
```

---

## Análisis estático PHPStan

Configurado al **nivel 9** (máximo) con Larastan.

```bash
# Ejecutar análisis
./vendor/bin/phpstan analyse

# En Docker
docker compose exec app ./vendor/bin/phpstan analyse
```

---

## Decisiones técnicas relevantes

### 1. Tablas separadas para reviews (no polimorfismo)

`course_reviews` e `instructor_reviews` en lugar de tabla polimórfica:
- FK constraints reales en PostgreSQL
- Índices más eficientes (sin columna de tipo string)
- Query planner con estadísticas exactas por tabla
- Autovacuum más eficiente

### 2. Optimización para millones de instructores

```php
$this->model
    ->select(['id', 'name', 'email', 'avatar_url'])  // solo columnas necesarias
    ->withCount('courses')                             // subquery COUNT, no N+1
    ->withAvg('reviews', 'rating')                    // subquery AVG, no N+1
    ->orderBy('id')                                   // índice primario, cero sort overhead
    ->paginate($perPage);                             // LIMIT/OFFSET nativo PG
```

### 3. Repository Pattern con interfaces

- Mockeo en tests sin tocar DB
- Sustituir implementaciones sin cambiar servicios
- Cumple DIP (Dependency Inversion Principle)

### 4. DTOs readonly (PHP 8.1+)

Inmutabilidad garantizada por PHP en tiempo de ejecución. Compatible con PHPStan nivel 9.

### 5. Soft deletes en entidades principales

`Course`, `Instructor` y `Lesson` usan `SoftDeletes` para recuperabilidad y auditoría.

---

## Estructura del proyecto

```
plataforma-cursos/
├── app/
│   ├── DTOs/                          # Data Transfer Objects (inmutables)
│   ├── Http/
│   │   ├── Controllers/               # Controladores HTTP + anotaciones Swagger
│   │   ├── Requests/                  # Form Requests (validación)
│   │   └── Resources/                 # API Resources (serialización)
│   ├── Models/                        # Eloquent Models con relaciones
│   ├── Repositories/
│   │   ├── Contracts/                 # Interfaces
│   │   └── Eloquent/                  # Implementaciones
│   ├── Services/                      # Lógica de negocio
│   └── Providers/
│       └── RepositoryServiceProvider.php
├── database/migrations/               # 10 migraciones con índices PG
├── docs/                              # Documentación por módulo
│   ├── ARCHITECTURE.md
│   ├── COURSES.md
│   ├── INSTRUCTORS.md
│   ├── LESSONS.md
│   ├── REVIEWS.md
│   ├── FAVORITES.md
│   └── USERS.md
├── docker/
│   ├── nginx/default.conf
│   └── php/local.ini
├── tests/Unit/
│   ├── Services/
│   └── DTOs/
├── docker-compose.yml
├── Dockerfile
├── phpstan.neon
└── README.md
```

---

## Contenedores Docker

| Servicio | Imagen | Puerto |
|---|---|---|
| `app` | PHP 8.3-FPM Alpine | interno |
| `nginx` | Nginx 1.25 Alpine | 8000:80 |
| `pgsql` | PostgreSQL 16 Alpine | 5432:5432 |
| `redis` | Redis 7 Alpine | 6379:6379 |

```bash
docker compose logs -f app        # logs de la app
docker compose exec app bash      # acceder al contenedor
docker compose down               # parar
docker compose down -v            # parar + borrar volúmenes (borra DB)
```
