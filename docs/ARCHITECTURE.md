# Архитектура MiningPulse

MiningPulse — мониторинг ASIC-стоек на майнинг-фермах: раннее обнаружение перегрева
и задымления point-сенсорами на стойках, с камерой-подтверждением инцидента перед
эскалацией тревоги (пожар/дым vs ложное срабатывание, факт несанкционированного
доступа/кражи оборудования).

## Слои (Clean Architecture + DDD + CQRS)

```
backend/src/
├── Domain/            — чистый PHP, без Laravel/Doctrine
│   ├── Entity/         сущности
│   ├── ValueObject/     value objects
│   ├── Enum/            enum'ы (Type/, Status/)
│   ├── Events/          доменные события
│   └── Ports/            интерфейсы репозиториев и внешних сервисов
├── Application/        — оркестрация, зависит только от Domain
│   ├── Command/, Handler/   команды на запись + их обработчики
│   ├── Query/                 запросы на чтение (CQRS, могут идти в обход репозиториев)
│   ├── DTO/                    Response DTO для Query-слоя
│   └── Listener/               подписчики на доменные события
└── Infrastructure/    — фреймворк, Doctrine, HTTP, очереди
    ├── Doctrine/Mappings/*.dcm.xml   XML-маппинг сущностей (без атрибутов/аннотаций)
    ├── Doctrine/Repository/           реализации Domain/Ports/*RepositoryInterface
    ├── Http/Controllers|Requests|Resources|Middleware
    ├── Console/Commands/               AMQP-консьюмеры, симуляторы
    ├── Jobs/                            Laravel-очереди (обработка снимков/анализ)
    ├── Services/                        внешние HTTP-клиенты (Telegram, vision-ai)
    └── ClickHouse/                      клиент + writer для аналитики
```

Правило зависимостей: `Domain` ничего не знает о фреймворке; `Application` знает
только интерфейсы `Domain/Ports`; `Infrastructure` реализует эти интерфейсы и
подключает Laravel/Doctrine; HTTP-контроллеры вызывают только Command Bus /
Handler'ы / Query — без бизнес-логики в контроллере.

Репозитории в `Domain/Ports` возвращают Domain-сущности напрямую. Doctrine
гидратирует их из XML-маппинга **без** отдельного слоя Eloquent-моделей/мапперов —
`Infrastructure/Doctrine/Repository/Doctrine*Repository` работает с
`EntityManagerInterface` напрямую.

## Сущности и их назначение

| Сущность | Роль |
|---|---|
| `Customer` | владелец фермы (клиент) |
| `Site` | площадка/локация клиента (может быть несколько ферм у одного клиента) |
| `Facility` | конкретный объект на площадке (контейнер/здание с ASIC-стойками) |
| `RackLayout` | схема размещения стоек на объекте (загруженное изображение/PDF + x/y-координаты нод) |
| `Device` (abstract) | базовый IoT-узел: `hardwareId` (LoRa DevEUI), `status`, `lastSeenAt`, позиция в `RackLayout` |
| `RackSensorNode extends Device` | point-сенсор на стойке (термо/дым), батарейный, LoRa |
| `VisionNode extends Device` | камера-нода в контейнере, шлёт chunked JPEG по LoRa |
| `Gateway extends Device` | edge-шлюз, агрегирует трафик нод перед отправкой в облако; имеет `secret` для HMAC-аутентификации |
| `IncidentEvent` | событие с `RackSensorNode`: `type` (overheat/smoke/intrusion), `confirmationStatus`, опциональная ссылка на подтверждающий `VisionCapture` |
| `VisionCapture` | кадр с `VisionNode`, результат AI-анализа (`detectionType`, `confidence`) |

`Device` — таблица `devices` с Doctrine `JOINED`-наследованием, дискриминатор
`type` (`rack_sensor_node` / `vision_node` / `gateway`), у каждого подтипа своя
таблица (`rack_sensor_nodes`, `vision_nodes`, `gateways`) с доп. полями.

### IncidentEvent — жизненный цикл подтверждения

```
RackSensorNode шлёт overheat/smoke/intrusion
        │
        ▼
IncidentEvent { confirmationStatus: PENDING }
        │
        ├─ confirm(visionCaptureId)         → CONFIRMED   (камера подтвердила)
        ├─ markFalsePositive(visionCaptureId)→ FALSE_POSITIVE (камера опровергла)
        └─ resolve()                         → RESOLVED    (инцидент закрыт)
```

`IncidentConfirmationStatus`: `pending | confirmed | false_positive | resolved`.
`IncidentType`: `overheat | smoke | intrusion`.

На сегодня линковка `IncidentEvent` ↔ `VisionCapture` (кто именно подтвердил
конкретный инцидент) не автоматизирована — `AnalyzeVisionFrameJob` сохраняет
результат AI-анализа в `VisionCapture.aiResult`, вызов `confirm()`/
`markFalsePositive()` на конкретном `IncidentEvent` — открытая задача.

## Поток событий: RackSensorNode → алерт

```mermaid
sequenceDiagram
    participant Node as RackSensorNode
    participant GW as Gateway
    participant MQ as RabbitMQ (amq.topic)
    participant Consumer as ReceiveRackSensorEventsCommand
    participant Handler as RegisterIncidentEventHandler
    participant DB as PostgreSQL
    participant CH as ClickHouse
    participant TG as Telegram
    participant WS as Broadcast (farm-events)

    Node->>GW: overheat/smoke/intrusion + battery/rssi
    GW->>MQ: publish routing_key=rack_sensor.<hardware_id>
    MQ->>Consumer: queue rack_sensor_inbound
    Consumer->>Handler: RegisterIncidentEventCommand
    Handler->>DB: IncidentEvent::create() + save()
    Handler->>WS: event(IncidentDetected)
    Note over WS: Listeners: LogIncidentDetected, CheckBatteryLevel,<br/>SendIncidentAlertNotification, WriteIncidentEventToClickHouse
    WS-->>TG: сообщение с типом инцидента
    WS-->>CH: writeIncidentEvent()
    WS-->>WS: broadcast канал farm-events, событие incident.detected
```

## Поток событий: VisionNode → AI-анализ кадра

```mermaid
sequenceDiagram
    participant Node as VisionNode
    participant GW as Gateway
    participant MQ as RabbitMQ
    participant Consumer as ReceiveVisionCapturesCommand
    participant Storage as Storage (local disk)
    participant Job1 as ProcessVisionCaptureJob
    participant Handler as RecordVisionCaptureHandler
    participant Job2 as AnalyzeVisionFrameJob
    participant AI as vision-ai (FastAPI)

    Node->>GW: chunked JPEG
    GW->>MQ: publish routing_key=vision_node.<hardware_id>
    MQ->>Consumer: queue vision_capture_inbound
    Consumer->>Storage: сохранить файл в vision-captures/
    Consumer->>Job1: dispatch (очередь vision_capture_jobs)
    Job1->>Handler: RecordVisionCaptureHandler
    Handler->>Handler: VisionCapture::create(), device.recordCapture()
    Handler->>Job2: event(VisionCaptureReceived) → DispatchVisionAnalysis
    Job2->>AI: POST /analyze {file_path} (очередь vision_analysis)
    AI-->>Job2: {detection: overheat|smoke|intrusion|none, confidence}
    Job2->>Job2: capture.recordAnalysis(result)
    Job2-->>Job2: writeVisionCapture() → ClickHouse
```

## RabbitMQ

Топология объявлена декларативно в `backend/docker/rabbitmq/definitions.json`
(грузится при старте контейнера). Exchange — дефолтный `amq.topic`.

| Очередь | Routing key (binding) | Кто пишет | Кто читает |
|---|---|---|---|
| `rack_sensor_inbound` | `rack_sensor.#` | Gateway | `amqp:receive-rack-sensor-events` |
| `vision_capture_inbound` | `vision_node.#` | Gateway | `amqp:receive-vision-captures` |
| `vision_capture_jobs` | — (Laravel queue, не AMQP-биндинг) | `ReceiveVisionCapturesCommand` (dispatch Job) | `queue:work rabbitmq --queue=vision_capture_jobs` |
| `vision_analysis` | — (Laravel queue) | `DispatchVisionAnalysis` listener | `queue:work rabbitmq --queue=vision_analysis` |

`vision_capture_jobs` и `vision_analysis` — это очереди Laravel-драйвера
(`vladimir-yuldashev/laravel-queue-rabbitmq`), а не тематические AMQP-биндинги;
тем не менее очередь должна быть заранее объявлена в RabbitMQ (durable), иначе
воркер падает с `not_found: no queue`, поэтому обе присутствуют в `definitions.json`.

Есть открытый пробел (унаследован из исходной архитектуры, не устранён): очереди
`notifications`/`monitoring`, которые слушают `SendLowBatteryNotification` и
`CheckBatteryLevel` (`ShouldQueue`), не объявлены в `definitions.json` и не имеют
своего `queue:work`-контейнера в docker-compose — эти джобы фактически не
обрабатываются в текущей топологии.

## Аутентификация Gateway

`Infrastructure/Http/Middleware/ValidateGatewaySignature.php` (alias
`gateway.signature`, зарегистрирован в `bootstrap/app.php`), применён к
POST-роутам регистрации устройств/событий:

1. Заголовок `X-Gateway-Key` — `hardwareId` шлюза → поиск `Gateway` в БД.
2. Заголовок `X-Gateway-Signature` — HMAC-SHA256 от тела запроса, ключ —
   `Gateway.secret` (per-device секрет, генерируется при регистрации
   `Gateway::generateSecret()` — `bin2hex(random_bytes(32))`).
3. Секрет отдаётся клиенту **один раз** — в ответе на `POST /v1/gateways`
   (`GatewayResource` включает поле `secret` только когда оно не `null`).
   Повторно получить его через API нельзя.

## ClickHouse (аналитика)

БД `miningpulse_analytics` (`backend/docker/clickhouse/init.sql`):

- `incident_events(id, sensor_node_id, type, confirmation_status, detected_at, battery_level, rssi, created_at)` — `MergeTree`, партиции по месяцу, `ORDER BY (sensor_node_id, detected_at)`
- `vision_captures(id, vision_node_id, file_path, file_size, captured_at, detection_type, confidence, created_at)` — аналогично, `ORDER BY (vision_node_id, captured_at)`

Пишет `Infrastructure/ClickHouse/ClickHouseAnalyticsService` (реализует
`Domain\Ports\AnalyticsWriterInterface`). Используется для тайм-серии графиков
(`GetIncidentEventsForAllTimeBySensorId`, `GetVisionDetectionsForAllTimeBySensorId`),
кэшируется в Redis на 15 минут.

## Известные ограничения (сознательно не устранены на этом этапе)

- `RackSensorNodeController` не имеет `destroy()`, хотя роут на него ссылается —
  унаследовано из исходного `MouseTrapController`.
- Колонка `gateways.secret` в БД `nullable`, а Doctrine-маппинг требует
  `nullable="false"` — безопасно для новой БД, но нужен бэкфилл перед накаткой
  на прод с уже существующими шлюзами.
- `vision-ai` — это заглушка (`insect-ai/main.py`, физически директория не
  переименована), отдаёт случайный `detection`/`confidence`. Реальная
  CV-модель — отдельная задача.
- Линковка `IncidentEvent.visionCaptureId` (какой именно кадр подтвердил
  инцидент) не автоматизирована.
