# Módulo: Favoritos (Favorites)

## Descripción

Los usuarios pueden marcar cursos como favoritos. Implementado como una relación Many-to-Many entre `User` y `Course` usando la tabla pivot `favorites`.

---

## Tabla Pivot: `favorites`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | — |
| `user_id` | bigint | FK → users | Usuario |
| `course_id` | bigint | FK → courses | Curso marcado |
| `created_at` | timestamp | useCurrent | Cuándo se añadió |

**Índices:**
- `UNIQUE (user_id, course_id)` — evita duplicados a nivel DB
- `INDEX (user_id)` — listar favoritos de un usuario
- `INDEX (course_id)` — listar quién marcó un curso

---

## Relaciones en los Modelos

```php
// User
public function favoriteCourses(): BelongsToMany
{
    return $this->belongsToMany(Course::class, 'favorites');
}

// Course
public function favoritedBy(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'favorites');
}
```

---

## Endpoints

### `GET /api/users/{userId}/favorites`
Lista paginada de cursos favoritos del usuario.

**Query params:**
- `per_page` (int, default: 15)

### `POST /api/users/{userId}/favorites/{courseId}`
Añade un curso a los favoritos del usuario. Usa `syncWithoutDetaching` para ser **idempotente** — llamar varias veces no crea duplicados ni errores.

**Response 200:**
```json
{ "message": "Course added to favorites." }
```

### `DELETE /api/users/{userId}/favorites/{courseId}`
Elimina un curso de los favoritos del usuario.

**Response 200:**
```json
{ "message": "Course removed from favorites." }
```

---

## Idempotencia

```php
// No lanza error si ya existe el favorito
$user->favoriteCourses()->syncWithoutDetaching([$course->id]);
```

`syncWithoutDetaching` hace un `INSERT ... ON CONFLICT DO NOTHING` efectivo, que además aprovecha el `UNIQUE (user_id, course_id)` de PostgreSQL.

---

## Nota de Implementación

La tabla `favorites` solo tiene `created_at`, no `updated_at`. Por eso la relación no usa `withTimestamps()`, ya que Laravel intentaría escribir ambas columnas.
