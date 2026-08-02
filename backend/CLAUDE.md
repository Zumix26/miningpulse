# MiningPulse - AI Instructions

## Environment
- PHP 8.4 + Laravel 12
- PostgreSQL 15+, Redis 7+, RabbitMQ, ClickHouse
- Architecture: Clean Architecture + DDD + CQRS
- ORM: **Doctrine ORM** (via `laravel-doctrine/orm`) — there is no Eloquent model layer for domain entities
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
Domain         → nothing external (no Laravel, no Doctrine)
Application    → Domain interfaces only
Infrastructure → Domain interfaces + Framework + Doctrine
HTTP layer     → Application (Commands/Handlers, Queries, DTOs) only
```

---

## Core Rules

**Domain Entities** — `final class` (or `abstract class` for `Device`), pure PHP with **no** Doctrine annotations/attributes and **no** Laravel imports, factory methods (`create()`), business logic on the entity itself. Mapping to the database lives entirely outside the entity, in Infrastructure.

**ValueObjects** — self-validating in constructor (e.g. `Domain\ValueObject\HardwareId`), mapped as Doctrine `<embeddable>`.

**Doctrine mapping (XML)** — entities are mapped via **XML mapping files**, not annotations/attributes: `backend/src/Infrastructure/Doctrine/Mappings/Domain.Entity.<Name>.dcm.xml` (naming convention `Domain.Entity.<Name>.dcm.xml` mirrors the FQCN with dots). Table/column names, types, and `enum-type` for backed enums are declared there. `Domain\Entity\Device` uses `inheritance-type="JOINED"` with a `<discriminator-map>` keyed by the `type` column.

**Repositories** — interfaces live in `Domain/Ports/*RepositoryInterface.php` and return Domain Entities. Implementations live in `Infrastructure/Doctrine/Repository/Doctrine*Repository.php` and talk to `Doctrine\ORM\EntityManagerInterface` **directly** — persist/find/remove the Domain Entity itself. There is **no Eloquent model, no Mapper class, no `toDomain()`/`toEloquent()` conversion** — Doctrine hydrates Domain Entities natively from the XML mapping.

**Custom Doctrine Types** — VOs that need custom (de)serialization (e.g. `HardwareId`) get a `Infrastructure/Doctrine/Types/*Type.php` extending `Doctrine\DBAL\Types\Type`, registered in `config/doctrine.php`.

**Commands** — `readonly class` in `Application/Command/`, only primitive types / Domain Enums in the constructor.

**Handlers** — `final readonly class` in `Application/Handler/`, single `handle()` method, orchestrate Domain Entities + Repository interfaces, dispatch Domain Events.

**DTOs** — `readonly class` in `Application/DTO/`, primitive types in the constructor, `fromDomain()` static factory to convert from a Domain Entity.

**Queries (CQRS)** — `final readonly class` in `Application/Query/`, single `execute()`, read-only. May run raw SQL/DQL via `EntityManagerInterface::getConnection()` or `createQueryBuilder()`, bypassing repositories, since they only read.

**Command Bus** — `App\Bus\CommandBusInterface`, implemented by `Infrastructure\Bus\LaravelCommandBus` (wraps Laravel's `Illuminate\Contracts\Bus\Dispatcher`). Command → Handler pairs are registered in `Infrastructure\Providers\DomainServiceProvider::boot()` via `Bus::map([...])`.

**Domain Events + Listeners** — Domain Events live in `Domain/Events/`. Listeners live in `Application/Listener/` and are registered in `Infrastructure\Providers\EventServiceProvider::$listen`.

**Controllers** — `Infrastructure/Http/Controllers/Api/V1/`, inject the Command Bus / Handlers / Queries / Repository interfaces only, return Resources, no business logic.

**FormRequests** — `Infrastructure/Http/Requests/`, validation only, `authorize(): true`.

**Resources** — `Infrastructure/Http/Resources/`, map a DTO or Domain Entity to the exact JSON contract consumed by the frontend. Don't rename response fields without checking the frontend contract.

---

## Common Mistakes

❌ Doctrine attributes/annotations on Domain Entities → ✅ XML mapping in `Infrastructure/Doctrine/Mappings/`
❌ Eloquent model for a domain concept → ✅ Doctrine-mapped Domain Entity + Doctrine repository
❌ A `Mapper`/`toDomain()`/`toEloquent()` layer → ✅ Doctrine hydrates the entity directly, no such layer exists here
❌ Repository injected in Controller for writes → ✅ Inject the Handler / Command Bus
❌ Handler has multiple public methods → ✅ Single `handle()`
❌ Validation in Handler/Controller → ✅ FormRequest
❌ Mutable ValueObject → ✅ validate in constructor, no public setters
❌ `fromRequest(FormRequest)` in Command/DTO → ✅ Controller assembles the Command from `$request->validated()`

---

## DI Bindings (DomainServiceProvider)

```php
$this->app->bind(DeviceRepositoryInterface::class, DoctrineDeviceRepository::class);
Bus::map([
    RegisterRackSensorNodeCommand::class => RegisterRackSensorNodeHandler::class,
]);
```
