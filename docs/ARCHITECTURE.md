# Arquitectura del Proyecto

## Visión General

**Plataforma Cursos** es una API REST construida sobre Laravel 12 con PostgreSQL. La arquitectura sigue los principios SOLID y está organizada en capas bien definidas para maximizar la mantenibilidad, testabilidad y escalabilidad.

---

## Capas de la Aplicación

```
HTTP Request
    │
    ▼
[Form Request]  ──────► Validación de entrada (Laravel validation rules)
    │
    ▼
[Controller]    ──────► Orquesta la respuesta. No contiene lógica de negocio.
    │
    ▼
[Service]       ──────► Lógica de negocio. Único punto de entrada por caso de uso.
    │
    ▼
[Repository]    ──────► Abstracción de acceso a datos. Toda query pasa por aquí.
    │
    ▼
[Model/ORM]     ──────► Eloquent + PostgreSQL
    │
    ▼
[DTO]           ──────► Transferencia de datos tipada entre capas
```

---

## Principios SOLID Aplicados

### S — Single Responsibility
Cada clase tiene una única razón para cambiar:
- `CourseController` → solo maneja HTTP
- `CourseService` → solo contiene lógica de negocio de cursos
- `CourseRepository` → solo gestiona persistencia de cursos
- `CourseRatingService` → solo calcula y gestiona ratings
- `InstructorReviewService` → solo gestiona y calcula reseñas de instructores
- `LessonService` → solo contiene la lógica de negocio de lecciones
- `UserService` → solo contiene la lógica de negocio de usuarios

### O — Open/Closed
Las interfaces de repositorio permiten extender el sistema sin modificar código existente. Ejemplo: se puede añadir `CachedCourseRepository` que implemente `CourseRepositoryInterface` sin tocar el controlador ni el servicio.

### L — Liskov Substitution
Todas las implementaciones de repositorio son sustituibles por sus interfaces. `CourseRepository` puede ser reemplazado por cualquier otra implementación (cache, ElasticSearch, etc.) sin romper el contrato.

### I — Interface Segregation
Las interfaces de repositorio son específicas por entidad y no fuerzan métodos innecesarios. `CourseReviewRepositoryInterface` solo expone lo que el sistema necesita de reviews.

### D — Dependency Inversion
Controladores y servicios dependen de abstracciones (`CourseRepositoryInterface`), nunca de implementaciones concretas (`CourseRepository`). El binding se realiza en `RepositoryServiceProvider`.

---

## Patrón Repository

### Por qué Repository Pattern

Aisla completamente la capa de datos del resto de la aplicación:

- **Testabilidad**: Los tests mockean la interfaz, no Eloquent ni la DB.
- **Flexibilidad**: Cambiar de Eloquent a Query Builder o raw SQL no afecta al servicio.
- **Centralización**: Todas las queries viven en un único lugar. Fácil de auditar, optimizar y revisar.

### Estructura

```
app/Repositories/
├── Contracts/                          ← Interfaces (contratos)
│   ├── CourseRepositoryInterface.php
│   ├── CourseReviewRepositoryInterface.php
│   ├── InstructorRepositoryInterface.php
│   ├── InstructorReviewRepositoryInterface.php
│   ├── LessonRepositoryInterface.php
│   └── UserRepositoryInterface.php
└── Eloquent/                           ← Implementaciones con Eloquent ORM
    ├── CourseRepository.php
    ├── CourseReviewRepository.php
    ├── InstructorRepository.php
    ├── InstructorReviewRepository.php
    ├── LessonRepository.php
    └── UserRepository.php
```

### Binding (RepositoryServiceProvider)

```php
$this->app->bind(CourseRepositoryInterface::class, CourseRepository::class);
```

---

## DTOs (Data Transfer Objects)

Los DTOs garantizan que los datos que entran al sistema estén tipados y sean inmutables (`readonly`):

```php
$dto = CourseDTO::fromArray($request->validated());
// $dto->instructorId es siempre int, nunca string
```

### Por qué readonly
- Inmutabilidad garantizada por PHP: no se puede modificar accidentalmente.
- Claridad de intención: los datos que viajan entre capas no cambian.
- Compatible con PHPStan nivel 9.

---

## Optimización para Grandes Volúmenes de Datos

### Problema planteado
El requisito indica que puede haber **millones de instructores**. La solución implementada:

1. **Select parcial**: `SELECT id, name, email, avatar_url` en lugar de `SELECT *`
2. **Paginación servidor**: nunca se cargan todos los registros en memoria
3. **Índices en PostgreSQL**: `ORDER BY id` usa el índice primario (B-tree), el más rápido posible
4. **`withCount` y `withAvg`**: subqueries SQL eficientes en lugar de N+1

```php
// InstructorRepository::paginateLightweight()
$this->model
    ->select(['id', 'name', 'email', 'avatar_url'])  // ← solo 4 columnas
    ->withCount('courses')                             // ← subquery COUNT
    ->withAvg('reviews', 'rating')                    // ← subquery AVG
    ->orderBy('id')                                   // ← índice primario
    ->paginate($perPage);                             // ← nunca todo en memoria
```

---

## Decisión: Tablas Separadas vs Polimorfismo

Se eligieron **tablas separadas** (`course_reviews`, `instructor_reviews`) sobre el patrón polimórfico por:

| Criterio | Polimórfico | Tablas Separadas |
|---|---|---|
| FK Constraints | ❌ No posible | ✅ Garantizado |
| Index efficiency | Compuesto (type+id) | Simple (id) |
| Query planner | Estimaciones imprecisas | Estadísticas exactas |
| Autovacuum PG | Una tabla masiva | Tablas independientes |
| Escalabilidad | Media | Alta |

---

## Stack Tecnológico

| Componente | Tecnología |
|---|---|
| Framework | Laravel 12 |
| Base de datos | PostgreSQL 16 |
| PHP | 8.3 |
| Web server | Nginx 1.25 |
| Análisis estático | PHPStan nivel 9 + Larastan |
| Documentación API | Swagger / OpenAPI 3.0 (L5-Swagger) |
| Tests | PHPUnit |
| Containerización | Docker + Docker Compose |
| Cache | Redis 7 |
