# Módulo: Reseñas y Calificaciones (Reviews)

## Descripción

Los usuarios pueden dejar comentarios y calificaciones (1-5 estrellas) tanto sobre **cursos** como sobre **instructores**. Se implementaron como tablas separadas en lugar del patrón polimórfico para maximizar el rendimiento a escala.

---

## Decisión Arquitectónica: Tablas Separadas

### Por qué NO polimorfismo

El patrón polimórfico (`reviewable_type` / `reviewable_id`) tiene estas limitaciones a escala:

```sql
-- Polimórfico: necesita filtrar por string en cada query
SELECT AVG(rating) FROM reviews
WHERE reviewable_type = 'App\\Models\\Course'
AND reviewable_id = 1;
-- ⚠️ Comparación de strings + índice compuesto menos eficiente
```

### Por qué SÍ tablas separadas

```sql
-- Tabla separada: query directa con índice simple
SELECT AVG(rating) FROM course_reviews WHERE course_id = 1;
-- ✅ Un solo índice numérico, estadísticas precisas para el query planner
```

**Ventajas adicionales:**
- FK constraints reales en PostgreSQL (`REFERENCES courses(id)`)
- Estadísticas de tabla independientes → mejores execution plans
- Autovacuum trabaja en tablas más pequeñas y enfocadas
- Escalabilidad horizontal independiente (sharding futuro)

---

## Modelo: `CourseReview`

**Tabla:** `course_reviews`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | — |
| `user_id` | bigint | FK → users | Usuario que reseña |
| `course_id` | bigint | FK → courses | Curso reseñado |
| `rating` | smallint | CHECK 1-5 | Calificación |
| `comment` | text | nullable | Comentario |
| `created_at` | timestamp | — | — |
| `updated_at` | timestamp | — | — |

**Índices:**
- `UNIQUE (user_id, course_id)` — un usuario, una reseña por curso
- `INDEX (course_id)` — búsqueda por curso
- `INDEX (course_id, rating)` — optimiza `AVG(rating) WHERE course_id = ?`

---

## Modelo: `InstructorReview`

**Tabla:** `instructor_reviews`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | — |
| `user_id` | bigint | FK → users | Usuario que reseña |
| `instructor_id` | bigint | FK → instructors | Instructor reseñado |
| `rating` | smallint | CHECK 1-5 | Calificación |
| `comment` | text | nullable | Comentario |
| `created_at` | timestamp | — | — |
| `updated_at` | timestamp | — | — |

**Índices:**
- `UNIQUE (user_id, instructor_id)` — un usuario, una reseña por instructor
- `INDEX (instructor_id, rating)` — optimiza AVG

---

## Endpoints

### `GET /api/courses/{id}/reviews`
Lista paginada de reseñas de un curso.

**Query params:**
- `per_page` (int, default: 15)

### `POST /api/courses/{id}/reviews`
Añade una reseña a un curso.

**Body:**
```json
{
  "user_id": 1,
  "rating": 5,
  "comment": "Excelente curso, muy bien explicado."
}
```

**Validaciones:**
- `user_id`: requerido, debe existir en `users`
- `rating`: requerido, entero entre 1 y 5
- `user_id + course_id`: combinación única, un usuario solo puede reseñar una vez el mismo curso
- `comment`: opcional, máx 2000 caracteres

**Response 201:**
```json
{
  "data": {
    "id": 1,
    "user_id": 1,
    "course_id": 3,
    "rating": 5,
    "comment": "Excelente curso.",
    "created_at": "2024-01-15T10:30:00.000Z"
  }
}
```

---

### `GET /api/instructors/{id}/reviews`
Lista paginada de reseñas de un instructor.

**Query params:**
- `per_page` (int, default: 15)

### `POST /api/instructors/{id}/reviews`
Añade una reseña a un instructor.

**Body:**
```json
{
  "user_id": 1,
  "rating": 4,
  "comment": "Explica muy bien y responde dudas con claridad."
}
```

**Validaciones:**
- `user_id`: requerido, debe existir en `users`
- `rating`: requerido, entero entre 1 y 5
- `user_id + instructor_id`: combinación única, un usuario solo puede reseñar una vez al mismo instructor
- `comment`: opcional, máx 2000 caracteres

**Response 201:**
```json
{
  "data": {
    "id": 1,
    "user_id": 1,
    "instructor_id": 2,
    "rating": 4,
    "comment": "Explica muy bien y responde dudas con claridad.",
    "created_at": "2024-01-15T10:30:00.000Z"
  }
}
```

---

## Service: `CourseRatingService`

Servicio dedicado exclusivamente al cálculo y gestión de ratings de cursos (SRP).

```php
final class CourseRatingService
{
    public function averageForCourse(int $courseId): float;  // AVG en DB
    public function countForCourse(int $courseId): int;      // COUNT en DB
    public function addReview(CourseReviewDTO $dto): CourseReview;
}
```

### Cálculo del Rating Promedio

```php
// CourseReviewRepository::averageRatingForCourse()
$avg = $this->model
    ->where('course_id', $courseId)
    ->avg('rating');

return round((float) $avg, 2);
```

PostgreSQL ejecuta esto como:
```sql
SELECT AVG(rating) FROM course_reviews WHERE course_id = ?;
```

El índice compuesto `(course_id, rating)` permite a PostgreSQL usar un **Index Only Scan**: recupera `rating` directamente del índice sin tocar la tabla principal.

---

## Repository: `CourseReviewRepository`

| Método | SQL Generado |
|---|---|
| `averageRatingForCourse(int)` | `SELECT AVG(rating) FROM course_reviews WHERE course_id = ?` |
| `countForCourse(int)` | `SELECT COUNT(*) FROM course_reviews WHERE course_id = ?` |
| `paginateByCourse(int, int)` | `SELECT * FROM course_reviews WHERE course_id = ? ORDER BY id DESC LIMIT ? OFFSET ?` |
| `create(CourseReviewDTO)` | `INSERT INTO course_reviews (...)` |

---

## Service: `InstructorReviewService`

Servicio dedicado a la gestión y cálculo de reseñas de instructores.

```php
final class InstructorReviewService
{
    public function listForInstructor(int $instructorId, int $perPage);
    public function create(array $data): InstructorReview;
    public function averageForInstructor(int $instructorId): float;
    public function countForInstructor(int $instructorId): int;
}
```

### Cálculo del Rating Promedio de Instructor

```sql
SELECT AVG(rating)
FROM instructor_reviews
WHERE instructor_id = ?;
```

Este cálculo es independiente del rating de los cursos. Solo considera la tabla `instructor_reviews`.

---

## Repository: `InstructorReviewRepository`

| Método | SQL Generado |
|---|---|
| `averageRatingForInstructor(int)` | `SELECT AVG(rating) FROM instructor_reviews WHERE instructor_id = ?` |
| `countForInstructor(int)` | `SELECT COUNT(*) FROM instructor_reviews WHERE instructor_id = ?` |
| `paginateByInstructor(int, int)` | `SELECT * FROM instructor_reviews WHERE instructor_id = ? ORDER BY id DESC LIMIT ? OFFSET ?` |
| `create(InstructorReviewDTO)` | `INSERT INTO instructor_reviews (...)` |
