# Módulo: Lecciones y Videos (Lessons & Videos)

## Descripción

Cada curso se compone de lecciones ordenadas. Cada lección tiene exactamente un video (relación `1:1`). Las lecciones incluyen un campo `order` para controlar la secuencia de contenidos.

---

## Modelo: `Lesson`

**Tabla:** `lessons`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | Identificador único |
| `course_id` | bigint | FK → courses, NOT NULL | Curso al que pertenece |
| `title` | varchar(255) | NOT NULL | Título de la lección |
| `description` | text | nullable | Descripción |
| `order` | integer unsigned | NOT NULL, default 0 | Posición en el curso |
| `duration_seconds` | integer unsigned | nullable | Duración total |
| `created_at` | timestamp | — | — |
| `updated_at` | timestamp | — | — |
| `deleted_at` | timestamp | nullable | Soft delete |

**Índices:**
- `PRIMARY KEY (id)`
- `INDEX (course_id, order)` — clave para ordenar lecciones de un curso sin sort extra

### Relaciones

```
Lesson ──belongs to──► Course
Lesson ──has one─────► Video
```

---

## Modelo: `Video`

**Tabla:** `videos`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | — |
| `lesson_id` | bigint | FK → lessons, UNIQUE | 1 video por lección |
| `url` | varchar(255) | NOT NULL | URL del video |
| `duration_seconds` | integer unsigned | default 0 | Duración |
| `provider` | enum | NOT NULL | `youtube`, `vimeo`, `local` |
| `created_at` | timestamp | — | — |
| `updated_at` | timestamp | — | — |

**Nota:** `UNIQUE(lesson_id)` en PostgreSQL garantiza la relación 1:1 a nivel de base de datos, sin depender solo de la lógica de aplicación.

### Relaciones

```
Video ──belongs to──► Lesson
```

---

## Diseño de la Relación 1:1 (Lesson → Video)

La clave `lesson_id` tiene restricción `UNIQUE` en la tabla `videos`. Esto garantiza:

1. **Integridad referencial en DB:** imposible insertar dos videos para la misma lección
2. **FK constraint:** si se elimina la lección (soft delete), la aplicación gestiona el video
3. **Eficiencia:** el índice único sirve también como índice de búsqueda

---

## Repository: `LessonRepository`

### `findByCourse(int $courseId): Collection`

```sql
SELECT lessons.*, videos.*
FROM lessons
LEFT JOIN videos ON videos.lesson_id = lessons.id
WHERE lessons.course_id = ? AND lessons.deleted_at IS NULL
ORDER BY lessons.order ASC;
```

El índice compuesto `(course_id, order)` hace que esta query sea extremadamente eficiente: no requiere sort adicional porque el orden ya está garantizado por el índice.

---

## Endpoints

### `GET /api/courses/{courseId}/lessons`
Lista las lecciones de un curso ordenadas por `order`.

### `POST /api/lessons`
Crea una nueva lección.

**Body:**
```json
{
  "course_id": 1,
  "title": "Introducción a Laravel",
  "description": "Conceptos base de la lección.",
  "order": 1,
  "duration_seconds": 900
}
```

### `GET /api/lessons/{id}`
Recupera una lección individual.

**Response 200:**
```json
{
  "data": {
    "id": 1,
    "course_id": 1,
    "title": "Introducción a Laravel",
    "description": "Conceptos base de la lección.",
    "order": 1,
    "duration_seconds": 900,
    "video": null,
    "created_at": "2024-01-15T10:30:00.000Z"
  }
}
```

### `PUT /api/lessons/{id}`
Actualiza una lección existente.

### `DELETE /api/lessons/{id}`
Elimina lógicamente una lección.

---

## DTO: `LessonDTO`

```php
LessonDTO::fromArray([
    'course_id' => 1,
    'title' => 'Introducción',
    'order' => 1,
    'description' => null,
    'duration_seconds' => 3600,
]);
```
