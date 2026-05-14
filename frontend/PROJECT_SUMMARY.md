# Pest Control Pro - Система мониторинга IoT ловушек

## ✅ Что реализовано

### 1. **API Интеграция**
- ✅ Axios клиент с базовым URL: `http://localhost:3000/api`
- ✅ TypeScript типы для всех сущностей (Traps, Gateways, Events)
- ✅ API сервисы для CRUD операций
- ✅ Composables для управления состоянием (useTraps, useGateways, useEvents)

### 2. **Интерфейс на русском языке**
- ✅ Меню полностью переведено
- ✅ Все лейблы и тексты на русском
- ✅ Константы для переводов в `src/constants/labels.ts`

### 3. **Dashboard (Панель управления)**
Главная страница с 4 видами статистики:
- ✅ **TrapMetrics** - 4 карточки метрик ловушек (всего, активные, на обслуживании, неисправные)
- ✅ **GatewayStatusCards** - карточки статусов шлюзов (онлайн, оффлайн, обслуживание)
- ✅ **EventsTimeSeriesChart** - график событий отлова по времени (ApexCharts)
- ✅ **PestTypeDistribution** - круговая диаграмма по типам вредителей
- ✅ **RecentEventsTable** - таблица последних событий

### 4. **Таблицы с данными**
- ✅ **TrapsTable** - таблица ловушек с:
  - Названием, типом, статусом, шлюзом, батареей, количеством отловов
  - Кнопками редактирования и удаления
  - Цветными бейджами для статусов
  - Прогресс-барами для батареи

- ✅ **GatewaysTable** - таблица шлюзов с:
  - Названием, статусом, количеством ловушек, последней активностью
  - Кнопками редактирования и удаления

- ✅ **EventsTable** - таблица событий отлова с:
  - Информацией о ловушке, времени отлова, батарее, RSSI

### 5. **CRUD операции**
- ✅ **TrapForm** - форма создания/редактирования ловушки с полями:
  - Название, ID устройства, шлюз, тип вредителя
  - Координаты (широта/долгота)
  - Адрес, здание, этаж, комната
  - Валидация всех обязательных полей

- ✅ **GatewayForm** - форма создания/редактирования шлюза
- ✅ **TrapFormModal** и **GatewayFormModal** - модальные окна для форм
- ✅ Полная интеграция с API (create, update, delete)

### 6. **Навигация**
Обновленное меню:
- 📊 Панель управления (`/`)
- 🎯 Ловушки (`/traps`)
- 🔌 Шлюзы (`/gateways`)
- 📅 События отлова (`/events`)
- 👤 Профиль (`/profile`)

### 7. **UX Features**
- ✅ Loading состояния во время загрузки данных
- ✅ Валидация форм с сообщениями об ошибках
- ✅ Confirmation dialogs при удалении
- ✅ Empty states для пустых таблиц
- ✅ Цветовые индикаторы:
  - Низкий заряд батареи (< 20%) - красный
  - Средний заряд (20-60%) - оранжевый
  - Хороший заряд (> 60%) - зеленый
- ✅ Темная тема (работает из коробки)

## 📁 Структура файлов

```
src/
├── types/              # TypeScript типы
│   ├── trap.types.ts
│   ├── gateway.types.ts
│   └── event.types.ts
├── services/           # API сервисы
│   ├── api.ts
│   ├── traps.service.ts
│   ├── gateways.service.ts
│   └── events.service.ts
├── composables/        # Vue composables
│   ├── useTraps.ts
│   ├── useGateways.ts
│   └── useEvents.ts
├── utils/              # Утилиты
│   ├── validation.ts
│   └── dateFormat.ts
├── constants/          # Константы
│   └── labels.ts
├── components/
│   └── pestcontrol/   # Компоненты для pest control
│       ├── TrapMetrics.vue
│       ├── GatewayStatusCards.vue
│       ├── PestTypeDistribution.vue
│       ├── EventsTimeSeriesChart.vue
│       ├── RecentEventsTable.vue
│       ├── TrapsTable.vue
│       ├── GatewaysTable.vue
│       ├── EventsTable.vue
│       └── forms/
│           ├── TrapForm.vue
│           ├── GatewayForm.vue
│           ├── TrapFormModal.vue
│           └── GatewayFormModal.vue
└── views/             # Страницы
    ├── Dashboard.vue
    ├── Traps/
    │   ├── TrapsList.vue
    │   └── TrapDetail.vue
    ├── Gateways/
    │   ├── GatewaysList.vue
    │   └── GatewayDetail.vue
    └── Events/
        └── EventsList.vue
```

## 🚀 Как использовать

### 1. Запустить backend API
Убедитесь, что ваш backend запущен на `http://localhost:3000/api`

### 2. Запустить frontend
```bash
npm run dev
```

### 3. Открыть в браузере
http://localhost:5173

## 📡 API Endpoints

Приложение ожидает следующие endpoints:

**Traps:**
- `GET /traps` - список всех ловушек
- `GET /traps/:id` - детали ловушки
- `POST /traps` - создать ловушку
- `PUT /traps/:id` - обновить ловушку
- `DELETE /traps/:id` - удалить ловушку
- `GET /traps/statistics` - статистика ловушек

**Gateways:**
- `GET /gateways` - список всех шлюзов
- `GET /gateways/:id` - детали шлюза
- `POST /gateways` - создать шлюз
- `PUT /gateways/:id` - обновить шлюз
- `DELETE /gateways/:id` - удалить шлюз
- `GET /gateways/statistics` - статистика шлюзов

**Events:**
- `GET /trap-events` - список событий (с фильтрами)
- `GET /trap-events/:id` - детали события
- `GET /trap-events/trap/:trapId` - события конкретной ловушки
- `GET /trap-events/timeseries` - данные для графика (временной ряд)

## 🎨 Темная тема

Приложение поддерживает темную тему. Переключатель находится в хедере.

## 📝 Следующие шаги

Для полной функциональности можно добавить:
1. ⏱️ Auto-refresh (polling каждые 30 сек для dashboard)
2. 🔔 Toast notifications вместо alert()
3. 📍 Карту с местоположением ловушек
4. 📊 Детальные страницы ловушек и шлюзов с историей
5. 🔍 Поиск и фильтрация в таблицах
6. 📄 Пагинация для больших списков

## 🛠️ Технологии

- Vue 3 (Composition API)
- TypeScript
- Vite
- Tailwind CSS 4
- ApexCharts (vue3-apexcharts)
- Axios
- Vue Router 4

## ✅ Готово к использованию!

Приложение полностью функционально и готово к подключению к вашему backend API.
