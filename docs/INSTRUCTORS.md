# Módulo: Instructores (Instructors)

## Descripción

Gestiona los instructores de la plataforma. Un instructor puede tener múltiples cursos y recibir reseñas independientes de las de sus cursos.

---

## Modelo: `Instructor`

**Tabla:** `instructors`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | Identificador único |
| `name` | varchar(255) | NOT NULL | Nombre completo |
| `email` | varchar(255) | UNIQUE, NOT NULL | Email único |
| `bio` | text | nullable | Biografía |
| `avatar_url` | varchar(255) | nullable | URL del avatar |
| `created_at` | timestamp | — | Fecha de creación |
| `updated_at` | timestamp | — | Última modificación |
| `deleted_at` | timestamp | nullable | Soft delete |

**Índices PostgreSQL:**
- `PRIMARY KEY (id)`
- `UNIQUE (email)`

### Relaciones

```
Instructor ──has many──► Course
Instructor ──has many──► InstructorReview
```

---

## Endpoints

### `GET /api/instructors`
Lista paginada y ligera de instructores. Optimizada para grandes volúmenes.

**Query params:**
- `per_page` (int, default: 100, max: 500)

**Estrategia de optimización:**
- Solo selecciona `id, name, email, avatar_url` (evita traer `bio` en listados)
- `courses_count` via subquery SQL
- `average_rating` via subquery SQL
- `ORDER BY id` — usa índice primario, el más rápido

---

### `POST /api/instructors`
Crea un nuevo instructor.

**Body:**
```json
{
  "name": "Jane Smith",
  "email": "jane@example.com",
  "bio": "Desarrolladora senior con 10 años de experiencia",
  "avatar_url": "https://cdn.example.com/avatars/jane.jpg"
}
```

**Validaciones:**
- `name`: requerido, máx 255 chars
- `email`: requerido, formato email válido, único en `instructors`
- `avatar_url`: debe ser URL válida si se provee

---

### `GET /api/instructors/{id}`
Detalle completo del instructor.

---

### `GET /api/instructors/{id}/rating`
Recupera estadísticas agregadas del instructor basadas exclusivamente en `instructor_reviews`.

**Response 200:**
```json
{
  "data": {
    "instructor_id": 1,
    "courses_count": 3,
    "average_rating": 4.5,
    "total_instructor_reviews": 12
  }
}
```

`courses_count` cuenta cursos del instructor, pero `average_rating` y `total_instructor_reviews` salen de la tabla `instructor_reviews`, no de `course_reviews`.

---

### `GET /api/instructors/{id}/reviews`
Lista paginada de reseñas del instructor.

**Query params:**
- `per_page` (int, default: 15)

---

### `POST /api/instructors/{id}/reviews`
Crea una reseña para el instructor.

**Body:**
```json
{
  "user_id": 1,
  "rating": 5,
  "comment": "Muy buena instructora."
}
```

---

### `PUT /api/instructors/{id}`
Actualización parcial. Solo actualiza los campos enviados.

---

### `DELETE /api/instructors/{id}`
Soft delete. Los cursos del instructor permanecen (cascade no eliminará cursos automáticamente en soft delete).

---

## Repository: `InstructorRepository`

### `paginateLightweight(int $perPage): LengthAwarePaginator`

Método clave para escalabilidad. Genera el siguiente SQL:

```sql
SELECT id, name, email, avatar_url,
  (SELECT COUNT(*) FROM courses WHERE instructor_id = instructors.id AND deleted_at IS NULL) AS courses_count,
  (SELECT AVG(rating) FROM instructor_reviews WHERE instructor_id = instructors.id) AS reviews_avg_rating
FROM instructors
WHERE deleted_at IS NULL
ORDER BY id ASC
LIMIT 100 OFFSET 0;
```

**Por qué es eficiente:**
1. No trae columnas de texto largo (`bio`) innecesariamente
2. Las subqueries aprovechan índices FK
3. `ORDER BY id` usa la clave primaria — cero overhead de sort
4. El `LIMIT/OFFSET` de Eloquent se traduce directamente a SQL nativo de PostgreSQL

---

## Rating del Instructor

El rating mostrado en `average_rating` se calcula sobre la relación `reviews()` del instructor:

```sql
SELECT AVG(rating)
FROM instructor_reviews
WHERE instructor_id = ?;
```

No reutiliza el rating de cursos. Esto mantiene separados:
- la percepción del instructor
- la percepción del contenido del curso

---

## DTO: `InstructorDTO`

```php
InstructorDTO::fromArray([
    'name' => 'John',
    'email' => 'john@example.com',
    'bio' => null,
    'avatar_url' => null,
]);
```

Propiedades `readonly` garantizan inmutabilidad. El mapeo `avatar_url` → `avatarUrl` y viceversa está centralizado en el DTO.
