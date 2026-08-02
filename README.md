# MiningPulse

IoT-мониторинг стоек ASIC-майнеров: раннее обнаружение перегрева и задымления с
камерой-подтверждением, плюс детекция несанкционированного доступа/кражи оборудования.

## Проблема

- Перегрев ASIC-стоек — частая причина пожаров на майнинг-фермах.
- Кража оборудования из контейнеров — вторая по частоте боль владельцев ферм.
- Ложные срабатывания дым-сенсоров без визуального подтверждения приводят либо к
  пропущенным пожарам, либо к лишним вызовам охраны/пожарных.

## Как это решается

- **RackSensorNode** — point-сенсор на стойке (термо/дым), работает на батарее с
  RTC power-gating (фермы часто в местах без стабильного питания на нодах).
- **VisionNode** — камера-нода в контейнере/зоне, передаёт chunked JPEG по LoRa
  (в контейнерах обычно нет Wi-Fi) для визуального подтверждения инцидента.
- **IncidentEvent** (`overheat` | `smoke` | `intrusion`) — событие от сенсора,
  при необходимости обогащённое кадром с VisionNode перед тем как поднимать тревогу.

## Архитектура

- **backend/** — Laravel 12, Clean Architecture + DDD + CQRS (Domain / Application /
  Infrastructure), Doctrine ORM, PostgreSQL, RabbitMQ (AMQP + MQTT для нод), ClickHouse
  для потока инцидентов с множества стоек, Redis.
- **frontend/** — Vue 3 + TypeScript, дашборд оператора фермы.
- **insect-ai/** — Python-сервис визуального анализа кадров с VisionNode (пожар/дым
  vs ложное срабатывание, подтверждение несанкционированного доступа).

## Локальный запуск

```bash
docker compose -f docker-compose.local.yml up -d --build
```

Backend поднимется на `http://localhost:8000`, frontend — на `http://localhost:8081`,
RabbitMQ management UI — на `http://localhost:15672`.

## Продакшн

```bash
docker compose up -d
```

Конфигурация через `.env` (см. `.env.example`).

## Документация

- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — слои DDD, сущности, потоки событий (RabbitMQ/ClickHouse), аутентификация Gateway
- [docs/API.md](docs/API.md) — все `/v1` эндпоинты, контракты запросов/ответов
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — локальный запуск, продакшн, переменные окружения, миграции
