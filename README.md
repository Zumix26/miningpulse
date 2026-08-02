# MiningPulse

IoT-система мониторинга стоек ASIC-майнеров: обнаружение перегрева и
задымления point-сенсорами на стойках с визуальным подтверждением инцидента
камерой перед эскалацией тревоги (пожар/дым vs ложное срабатывание,
несанкционированный доступ/кража оборудования).

## Сущности

- **RackSensorNode** — point-сенсор на стойке (термо/дым), питание от
  батареи, RTC power-gating, передача данных по LoRa.
- **VisionNode** — камера в контейнере, передаёт chunked JPEG по LoRa.
- **Gateway** — узел, агрегирующий трафик сенсоров/камер перед отправкой в
  облако. Аутентификация — HMAC-подпись на секрете, выданном при
  регистрации.
- **IncidentEvent** — событие от `RackSensorNode`: тип (`overheat` /
  `smoke` / `intrusion`), статус подтверждения
  (`pending → confirmed / false_positive → resolved`), опциональная ссылка
  на подтверждающий `VisionCapture`.
- **VisionCapture** — кадр с `VisionNode` с результатом AI-анализа
  (`detection_type`, `confidence`).
- **Customer / Site / Facility / RackLayout** — иерархия площадок клиента
  (клиент → площадка → объект → схема размещения стоек).

## Технологический стек

- **backend/** — Laravel 12, Clean Architecture + DDD + CQRS (Domain /
  Application / Infrastructure), Doctrine ORM, PostgreSQL, RabbitMQ
  (AMQP), ClickHouse (аналитика/тайм-серии), Redis (кэш).
- **frontend/** — Vue 3 + TypeScript, дашборд оператора.
- **insect-ai/** — Python (FastAPI) сервис анализа кадров с камер;
  контракт `{detection: overheat|smoke|intrusion|none, confidence}`.
  Текущая реализация — заглушка со случайным ответом, реальная CV-модель
  не подключена.

Подробное описание слоёв, доменной модели, потока событий через
RabbitMQ/ClickHouse и схемы аутентификации — в
[docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).

## Запуск (локально)

```bash
docker compose -f docker-compose.local.yml up -d --build
docker exec backend_local php artisan migrate --force
```

| Сервис | URL |
|---|---|
| backend (API) | `http://localhost:8000` |
| frontend | `http://localhost:8081` |
| RabbitMQ management | `http://localhost:15672` |
| vision-ai | `http://localhost:5000` |

При первом запуске RabbitMQ импортирует конфигурацию очередей около 45
секунд — AMQP-консьюмеры первое время могут падать с ошибкой подключения,
это штатно, они переподключатся сами (`restart: always`).

## Запуск (продакшн)

```bash
docker compose up -d
```

Конфигурация — через `.env` (см. `.env.example`). Подробности —
[docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

## API

Все эндпоинты — под `/api/v1`, полный список и контракты запросов/ответов
в [docs/API.md](docs/API.md).

## Документация

- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — слои DDD, сущности, потоки событий (RabbitMQ/ClickHouse), аутентификация Gateway
- [docs/API.md](docs/API.md) — все `/v1` эндпоинты, контракты запросов/ответов
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — локальный запуск, продакшн, переменные окружения, миграции

## Известные ограничения

- `insect-ai` — заглушка (случайный ответ), без реальной CV-модели.
- Связка `IncidentEvent.vision_capture_id` с конкретным подтверждающим
  кадром не автоматизирована.
- `RackSensorNodeController` не реализует `destroy()`, хотя роут объявлен.
- Очереди `notifications`/`monitoring` не подключены к отдельному
  воркеру в docker-compose.

Полный список — в конце [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md).
