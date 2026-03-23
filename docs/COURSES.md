# Módulo: Cursos (Courses)

## Descripción

Módulo central de la plataforma. Gestiona el ciclo de vida completo de los cursos: creación, edición, publicación, eliminación y consulta. Incluye la lógica de slug auto-generado y la recuperación optimizada de instructores.

---

## Modelo: `Course`

**Tabla:** `courses`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | Identificador único |
| `instructor_id` | bigint | FK → instructors, NOT NULL | Instructor propietario |
| `title` | varchar(255) | NOT NULL | Título del curso |
| `description` | text | nullable | Descripción detallada |
| `slug` | varchar(255) | UNIQUE, NOT NULL | URL amigable |
| `price` | decimal(10,2) | default 0.00 | Precio del curso |
| `is_published` | boolean | default false | Estado de publicación |
| `created_at` | timestamp | — | Fecha de creación |
| `updated_at` | timestamp | — | Última modificación |
| `deleted_at` | timestamp | nullable | Soft delete |

**Índices PostgreSQL:**
- `PRIMARY KEY (id)`
- `UNIQUE (slug)`
- `INDEX (instructor_id)`
- `INDEX (is_published)`
- `INDEX (is_published, created_at)` — para filtros combinados frecuentes

### Relaciones

```
Course ──belongs to──► Instructor
Course ──has many────► Lesson
Course ──has many────► CourseReview
Course ──belongs to many (pivot: favorites)──► User
```

---

## Endpoints

### `GET /api/courses`
Lista paginada de cursos. Incluye instructor (solo `id,name,email`), conteo de lecciones y rating promedio.

**Query params:**
- `per_page` (int, default: 15)
- `page` (int, default: 1)

**Response 200:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Laravel desde cero",
      "slug": "laravel-desde-cero",
      "price": "49.99",
      "is_published": true,
      "lessons_count": 12,
      "average_rating": 4.6,
      "instructor": { "id": 1, "name": "John Doe", "email": "john@example.com" }
    }
  ],
  "meta": { "current_page": 1, "per_page": 15, "total": 150 }
}
```

---

### `POST /api/courses`
Crea un nuevo curso.

**Body:**
```json
{
  "instructor_id": 1,
  "title": "Laravel desde cero",
  "slug": "laravel-desde-cero",     // opcional, se genera desde title
  "description": "...",
  "price": 49.99,
  "is_published": false
}
```

**Validaciones:**
- `instructor_id`: requerido, debe existir en `instructors`
- `title`: requerido, máx 255 chars
- `slug`: único, solo letras minúsculas, números y guiones (`/^[a-z0-9\-]+$/`)
- `price`: numérico, min 0, max 99999.99

**Response 201:** Objeto `CourseResource` completo.

---

### `GET /api/courses/{id}`
Detalle de un curso con instructor y lecciones (incluyendo video).

**Response 200:** `CourseResource` con relaciones.
**Response 404:** `{ "message": "Course not found." }`

---

### `PUT /api/courses/{id}`
Actualización parcial o total de un curso. Si se envía `title` sin `slug`, el slug se regenera automáticamente.

---

### `DELETE /api/courses/{id}`
Soft delete del curso. No elimina físicamente el registro (se puede recuperar).

**Response 204:** Sin body.

---

### `GET /api/courses/instructors-list`
Recupera todos los instructores registrados en la plataforma.

**Optimización implementada para millones de registros:**
- `SELECT id, name, email, avatar_url` (no `SELECT *`)
- Paginación por defecto de 100 registros
- Capped a 500 máximo por petición
- `ORDER BY id` usa el índice primario B-tree
- Subqueries para `courses_count` y `average_rating` en lugar de N+1

---

### `GET /api/courses/{id}/rating`
Calcula el rating promedio del curso vía `CourseRatingService`.

**Response 200:**
```json
{
  "data": {
    "course_id": 1,
    "average_rating": 4.25,
    "total_reviews": 48
  }
}
```

---

## Flujo de Creación

```
POST /api/courses
    │
    ▼
StoreCourseRequest::rules()    ← Validación automática de Laravel
    │
    ▼
CourseController::store()      ← Recoge validated(), delega a Service
    │
    ▼
CourseService::create()        ← Genera slug si no viene, crea DTO
    │
    ▼
CourseDTO::fromArray()         ← Tipado fuerte de los datos
    │
    ▼
CourseRepository::create()     ← Eloquent insert en PostgreSQL
    │
    ▼
CourseResource::toArray()      ← Serialización de la respuesta
    │
    ▼
HTTP 201 Created
```

---

## Service: `CourseService`

**Responsabilidad:** Lógica de negocio de cursos.

| Método | Descripción |
|---|---|
| `list(int $perPage)` | Delega paginación al repositorio |
| `findOrFail(int $id)` | Busca por ID, lanza 404 si no existe |
| `create(array $data)` | Auto-genera slug, construye DTO, persiste |
| `update(Course, array)` | Merge con valores actuales, actualiza |
| `delete(Course)` | Soft delete vía repositorio |

---

## Service: `CourseRatingService`

**Responsabilidad única:** Calcular y gestionar ratings de cursos.

```php
$service->averageForCourse(int $courseId): float
$service->countForCourse(int $courseId): int
$service->addReview(CourseReviewDTO $dto): CourseReview
```

El cálculo se realiza con `AVG(rating)` directo en PostgreSQL, aprovechando el índice compuesto `(course_id, rating)` de la tabla `course_reviews`.
