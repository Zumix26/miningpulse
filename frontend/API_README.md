# API Integration

## Генерация типов из OpenAPI

```bash
# Регенерировать типы из API
npm run generate-api-types
```

Типы генерируются в `src/types/api.types.ts` и автоматически используются во всех сервисах через `src/types/api-helpers.ts`.

## Структура API

**Base URL:** `http://localhost:8000/api`

**Endpoints:**
- `/v1/customers` - клиенты
- `/v1/facilities` - объекты
- `/v1/gateways` - шлюзы
- `/v1/traps` - ловушки
- `/v1/trap-events` - события

Все типы автоматически синхронизированы с бэкендом.
