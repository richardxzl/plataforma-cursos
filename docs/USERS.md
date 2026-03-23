# Módulo: Usuarios (Users)

## Descripción

Los usuarios pueden darse de alta en la plataforma, actualizar sus datos, eliminarse y participar en funcionalidades transversales como reseñas y favoritos.

---

## Modelo: `User`

**Tabla:** `users`

| Columna | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigserial | PK | Identificador único |
| `name` | varchar(255) | NOT NULL | Nombre del usuario |
| `email` | varchar(255) | UNIQUE, NOT NULL | Email único |
| `password` | varchar(255) | NOT NULL | Password hasheado |
| `created_at` | timestamp | nullable | Fecha de creación |
| `updated_at` | timestamp | nullable | Última modificación |

### Relaciones

```
User ──has many────────► CourseReview
User ──has many────────► InstructorReview
User ──belongs to many─► Course (favorites)
```

---

## Endpoints

### `GET /api/users`
Lista paginada de usuarios.

**Query params:**
- `per_page` (int, default: 15)

### `POST /api/users`
Crea un nuevo usuario.

**Body:**
```json
{
  "name": "Grace Hopper",
  "email": "grace@plataforma-cursos.com",
  "password": "password123"
}
```

### `GET /api/users/{id}`
Recupera un usuario individual.

### `PUT /api/users/{id}`
Actualiza parcialmente un usuario.

### `DELETE /api/users/{id}`
Elimina un usuario.

---

## Seguridad de Password

El password nunca se expone en las respuestas del API. Antes de persistirlo se almacena hasheado desde la capa de servicio.

---

## Integración con Favoritos y Reviews

El módulo de usuarios es el punto de referencia para:
- `POST /api/users/{userId}/favorites/{courseId}`
- `DELETE /api/users/{userId}/favorites/{courseId}`
- `GET /api/users/{userId}/favorites`
- creación de reseñas en cursos e instructores mediante `user_id`
