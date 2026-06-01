# IoT Trap System - AI Instructions

## Environment
- PHP 8.5 + Laravel 12
- PostgreSQL 15+, Redis 7+
- Architecture: Clean Architecture + DDD + CQRS
- Every file: `declare(strict_types=1);`

---

## Architectural Agent Protocol

Before writing or editing ANY file, output a justification block:

```
[LAYER]      Domain | Application | Infrastructure
[REASON]     Why this code belongs here (1 sentence)
[DEPENDS ON] What this class may import
[FORBIDDEN]  What this class must NOT import
[VIOLATION?] Yes/No — if Yes, describe and propose correction
```

### Dependency Rules

```
Domain         → nothing external (no Laravel, no Eloquent)
Application    → Domain interfaces only
Infrastructure → Domain interfaces + Framework
HTTP layer     → Application (UseCases, Queries, DTOs) only
```

---

## Core Rules

**Domain Entities** — `final class`, pure PHP, factory methods (`create()`, `fromPrimitives()`), business logic on the entity itself

**ValueObjects** — `readonly`, self-validating in constructor

**Repository Interfaces** — in `Domain/`, return Domain Entities (never Eloquent)

**Eloquent Models** — prefix `Eloquent*`, in `Infrastructure/`, use `HasUuids` + `SoftDeletes`

**Mappers** — `toDomain(EloquentModel): Entity` and `toEloquent(Entity): EloquentModel`

**UseCases** — `final class`, single `execute()`, wrap writes in `DB::transaction()`, dispatch Domain Events

**DTOs** — `readonly class`, примитивные типы в конструкторе, конвертация из Request — в Controller

**Commands** — `readonly class`, только примитивные типы / Domain Enums в конструкторе, NO `fromRequest`

**Queries (CQRS)** — single `execute()`, read-only, may bypass repository

**Controllers** — inject UseCases/Queries only, return Resources, no business logic

**FormRequests** — validation only, `authorize(): true`

---

## Common Mistakes

❌ Eloquent in `Domain/` → ✅ Pure PHP Entities  
❌ Repository returns Eloquent → ✅ Use Mapper, return Entity  
❌ Repository injected in Controller → ✅ Inject UseCase  
❌ UseCase has multiple public methods → ✅ Single `execute()`  
❌ Validation in UseCase/Controller → ✅ FormRequest  
❌ Mutable ValueObject → ✅ `readonly`  
❌ Write without transaction → ✅ `DB::transaction()`  
❌ `fromRequest(FormRequest)` в Command/DTO → ✅ Controller сам собирает из `$request->validated()`  

---

## DI Bindings (DomainServiceProvider)

```php
$this->app->bind(TrapRepositoryInterface::class, EloquentTrapRepository::class);
$this->app->singleton(TrapMapper::class);
```
