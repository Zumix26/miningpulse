# Деплой и локальный запуск

## Локально (разработка)

```bash
docker compose -f docker-compose.local.yml up -d --build
```

Первый запуск на чистом volume — накатить миграции и (опционально) сиды:

```bash
docker exec backend_local php artisan migrate --force
```

Точки входа:

| Сервис | URL/порт |
|---|---|
| backend (API) | `http://localhost:8000`, healthcheck `/up` |
| frontend (Vite dev-сервер) | `http://localhost:8081` |
| vision-ai | `http://localhost:5000`, healthcheck `/health` |
| RabbitMQ management UI | `http://localhost:15672` (admin / см. `RABBITMQ_PASSWORD` в `.env`) |
| ClickHouse HTTP | `http://localhost:8123` |
| PostgreSQL | `localhost:5432` |
| Redis | `localhost:6379` |

### Известный нюанс запуска

RabbitMQ импортирует `definitions.json` (пользователи/очереди/биндинги) при
старте — это занимает **~45-50 секунд** на слабом железе. Контейнеры-консьюмеры
(`rack_sensor_receiver`, `vision_capture_receiver`, `vision_capture_processor`,
`vision_analysis_worker`) стартуют раньше и первое время падают с
`Connection refused` / `stream_socket_client()`. Это ожидаемо — у них
`restart: always`, они сами поднимутся, как только RabbitMQ примет соединения.
Ждать не нужно, просто не пугаться первых логов после `docker compose up`.

Если меняете `backend/docker/rabbitmq/definitions.json` (например, добавляете
очередь) — файл читается **только при старте** контейнера rabbitmq, монтируется
`:ro`. Изменения требуют пересоздания контейнера:

```bash
docker compose -f docker-compose.local.yml up -d --force-recreate rabbitmq
```

### Namespace-контейнеры со старыми именами

Если стек когда-то запускался до переименования проекта в MiningPulse, при
`docker compose up` появится предупреждение `Found orphan containers
(mouse_trap_receiver, trap_snapshot_receiver, insect_ai, ...)`. Убрать:

```bash
docker compose -f docker-compose.local.yml up -d --remove-orphans
```

## Продакшн

```bash
docker compose up -d
```

Отличия от локального compose:
- образы тянутся из registry (`${CI_REGISTRY_IMAGE}/backend`, `/frontend`,
  `/vision-ai`), а не собираются локально
- `app` слушает `php-fpm` на 9000 (нужен внешний nginx/reverse-proxy — в
  проекте его конфиг не описан, разворачивать отдельно)
- `frontend` — собранный статический билд за nginx (порт 80 внутри контейнера)
- сеть/БД/очереди — с реальными паролями из `.env`, не хардкодом

## Переменные окружения

`.env.example` (корень репозитория, используется prod-compose через `env_file`):

| Переменная | Назначение |
|---|---|
| `CI_REGISTRY_IMAGE` | базовый путь до образов в registry |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | PostgreSQL |
| `REDIS_CLIENT`, `REDIS_HOST` | Redis |
| `RABBITMQ_HOST`, `RABBITMQ_LOGIN`, `RABBITMQ_PASSWORD` | RabbitMQ |
| `VISION_ANALYSIS_URL` | URL сервиса vision-ai (`http://vision-ai:5000/analyze`) |

`backend/.env` (Laravel, монтируется в контейнер `app` и все PHP-воркеры):
дополнительно `APP_KEY`, `APP_URL`, `QUEUE_CONNECTION=rabbitmq`,
`BROADCAST_CONNECTION=reverb` + `REVERB_*` (для WebSocket-канала
`farm-events`), `CLICKHOUSE_*` (host/port/database/user/password — по
умолчанию берутся из `config/clickhouse.php`, если не заданы явно).

`local` docker-compose не использует `env_file` для `app` — переменные
берутся из смонтированного `backend/.env` напрямую (том `./backend:/var/www`),
поэтому локальные правки `.env` подхватываются без пересборки образа.

## Миграции

Схема управляется стандартными Laravel-миграциями
(`backend/database/migrations/`), несмотря на то что сущности читаются/пишутся
через Doctrine ORM — это два независимых слоя: Laravel Schema Builder создаёт
таблицы, Doctrine XML-маппинг (`Infrastructure/Doctrine/Mappings/`) описывает,
как сущности на них ложатся.

```bash
docker exec backend_local php artisan migrate --force   # применить
docker exec backend_local php artisan migrate:rollback   # откатить последний батч
```

Миграции `2026_08_02_*` — это цепочка переименования схемы pest-control →
MiningPulse (порядок важен, если катите с нуля): сначала конвертация
дискриминатора `devices.type`, затем переименование таблиц/колонок, затем
добавление новых колонок (`incident_events.type/confirmation_status/
vision_capture_id`, `gateways.secret`). Все обратимы (`down()`).

## Сборка образов вручную (без CI)

```bash
docker build -t <registry>/backend:latest ./backend
docker build -t <registry>/frontend:latest ./frontend
docker build -t <registry>/vision-ai:latest ./insect-ai   # директория физически не переименована
docker push <registry>/backend:latest
docker push <registry>/frontend:latest
docker push <registry>/vision-ai:latest
```

CI-пайплайн (`.gitlab-ci.yml`) всё ещё настроен на GitLab Container Registry —
при переезде на GitHub его нужно заменить на GitHub Actions отдельно, это не
входит в переименование проекта.
