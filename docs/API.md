# API-справочник MiningPulse

Базовый URL: `http://<host>/api/v1`. Формат — JSON, `snake_case` в телах
запросов/ответов. Swagger-аннотации (частично) сгенерированы через
`darkaonline/l5-swagger` — там, где они есть в коде, актуальный OpenAPI-документ
доступен по `/api/documentation` при `L5_SWAGGER_GENERATE_ALWAYS=true`.

Ошибки валидации возвращаются в стандартном формате Laravel (422,
`{"message": "...", "errors": {"field": ["..."]}}`), но **только если** запрос
шлёт заголовок `Accept: application/json` — иначе Laravel рендерит HTML-страницу
ошибки. Всегда посылайте этот заголовок из клиента.

Роуты, отмеченные 🔒, защищены middleware `gateway.signature` (см.
[ARCHITECTURE.md](ARCHITECTURE.md#аутентификация-gateway)) — требуют заголовки
`X-Gateway-Key` (hardware_id шлюза) и `X-Gateway-Signature`
(`hex(hmac_sha256(raw_body, gateway.secret))`).

## Customers

| | |
|---|---|
| `GET /customers` | список, `{data: [{id, name, email, status}]}` |
| `GET /customers/{id}` | одна запись или 404 `{error}` |
| `POST /customers` | body `{name, email, status?}` (status по умолчанию `active`) → 201 |

## Sites (площадки клиента)

| | |
|---|---|
| `GET /sites?customer_id=` | список, `customer_id` опционален как фильтр |
| `POST /sites` | body `{customer_id (uuid, exists), name}` → 201 |
| `DELETE /sites/{id}` | 204, либо 404 если не найден |

Ответ: `{id, customer_id, name, created_at}`.

## Facilities (объекты — контейнеры/здания со стойками)

| | |
|---|---|
| `GET /facilities` | список с агрегатами: `{data: [{id, site_id, name, address, created_at, updated_at, stats: {rack_sensor_nodes, vision_nodes, gateways, offline_count, total_incidents}}]}`. Кэшируется в Redis 10 минут (`facilities_list`) |
| `POST /facilities` | body `{site_id (uuid, exists), name, address}` → 201 |
| `DELETE /facilities/{id}` | 204 либо 404 |

## Gateways

| | |
|---|---|
| `GET /gateways` | `{data: [{hardware_id, status, last_seen_at}]}` |
| `POST /gateways` | body `{hardware_id}` → 201, `{hardware_id, status, last_seen_at, secret}` — **`secret` отдаётся один раз, сохраните сразу** |

## Rack Sensor Nodes (point-сенсоры)

| | |
|---|---|
| `GET /rack-sensor-nodes` | `{data: [{id, hardware_id, status}]}` |
| `POST /rack-sensor-nodes` 🔒 | body `{hardware_id}` (16 hex, LoRa DevEUI, unique) → 201 |
| `DELETE /rack-sensor-nodes/{id}` | **роут объявлен, но контроллер не реализует `destroy()` — вернёт 500.** См. известные ограничения в ARCHITECTURE.md |

## Vision Nodes (камеры)

| | |
|---|---|
| `GET /vision-nodes` | `{data: [{id, hardware_id, status, last_capture_at}]}` |
| `POST /vision-nodes` 🔒 | body `{hardware_id}` (16 hex, unique) → 201 |

## Incident Events

| | |
|---|---|
| `POST /incident-events` 🔒 | body ниже → 201, `IncidentEventResource` |
| `GET /rack-sensor-nodes/{sensorId}/incidents` | `{data: [IncidentEventResource]}` — читает напрямую из репозитория, без пагинации |
| `GET /rack-sensor-nodes/{sensorId}/incidents/stats` | тайм-серия из ClickHouse: `[{date, total}]`, кэш Redis 15 мин |

Тело `POST /incident-events`:
```json
{
  "sensor_node_id": "uuid, exists:devices",
  "type": "overheat | smoke | intrusion",
  "timestamp": 1704067200,
  "metadata": {
    "battery_level": 0-100,
    "rssi": -120..0
  }
}
```

`IncidentEventResource`:
```json
{
  "id": "uuid",
  "sensor_node_id": "uuid",
  "type": "overheat",
  "detected_at": "2026-08-02T12:00:00+00:00",
  "battery_level": 85,
  "rssi": -65,
  "confirmation_status": "pending",
  "vision_capture_id": null,
  "signal_quality": "good",
  "has_weak_signal": false,
  "metadata": { "battery_level": 85, "rssi": -65 },
  "created_at": "2026-08-02T12:00:00+00:00"
}
```

## Vision Captures

| | |
|---|---|
| `POST /vision-captures` 🔒 | **всегда 501** `{"error": "Upload via HTTP not implemented. Use AMQP flow."}` — кадры принимаются только через AMQP (`amqp:receive-vision-captures`), HTTP-роут существует для полноты контракта, не для реального использования |
| `GET /vision-nodes/{visionNodeId}/captures` | `{data: [VisionCaptureResource]}` |
| `GET /vision-nodes/{visionNodeId}/captures/stats` | тайм-серия детекций из ClickHouse (без учёта `none`), кэш Redis 15 мин |

`VisionCaptureResource`:
```json
{
  "id": "uuid",
  "vision_node_id": "uuid",
  "photo_url": "http://.../api/v1/vision-captures/{id}/image",
  "file_size": 123456,
  "captured_at": "2026-08-02T12:00:00+00:00",
  "detection_type": "overheat | smoke | intrusion | null",
  "confidence": 0.87,
  "created_at": "2026-08-02T12:00:00+00:00"
}
```

## Rack Layouts (схемы стоек)

| | |
|---|---|
| `GET /facilities/{facilityId}/rack-layouts` | `{data: [RackLayoutResource]}` |
| `POST /facilities/{facilityId}/rack-layouts` | multipart: `name`, `image` (jpg/jpeg/png/webp/pdf, ≤20MB) → 201 |
| `DELETE /rack-layouts/{id}` | 204 либо 404, удаляет и файл на диске |
| `GET /rack-layouts/{id}/image` | стримит файл (`image/jpeg` или `application/pdf`) |
| `GET /rack-layouts/{id}/devices` | `{data: [{id, hardware_id, type, status, x_coord, y_coord}]}` — все устройства на этой раскладке |

`RackLayoutResource`: `{id, facility_id, name, image_url, created_at}`.

## Devices (общее размещение на раскладке)

| | |
|---|---|
| `PATCH /devices/{deviceId}/placement` | body `{rack_layout_id?: uuid|null, x_coord?: 0-100, y_coord?: 0-100}` → 204. `rack_layout_id: null` снимает устройство с раскладки |

## Коды ошибок

- `401` — отсутствует/неверный `X-Gateway-Key` или `X-Gateway-Signature` на 🔒-роутах
- `404` — `{"error": "..."}` (не единый формат с 422, это ручной `response()->json()`, а не exception handler)
- `422` — валидация FormRequest, стандартный формат Laravel
- `501` — `POST /vision-captures` (см. выше, ожидаемое поведение)
