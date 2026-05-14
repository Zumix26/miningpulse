export const LABELS = {
  // Navigation
  dashboard: 'Панель управления',
  customers: 'Клиенты',
  facilities: 'Объекты',
  devices: 'Устройства',
  traps: 'Ловушки',
  gateways: 'Шлюзы',
  events: 'События отлова',
  profile: 'Профиль',

  // Trap related
  trapName: 'Название ловушки',
  hardwareId: 'ID устройства',
  trapType: 'Тип вредителя',
  trapStatus: 'Статус',
  batteryLevel: 'Уровень батареи',
  totalCatches: 'Всего отловов',
  lastEvent: 'Последнее событие',
  location: 'Местоположение',
  address: 'Адрес',
  building: 'Здание',
  floor: 'Этаж',
  room: 'Комната',
  latitude: 'Широта',
  longitude: 'Долгота',
  coordinates: 'Координаты',

  // Trap types
  rat: 'Крыса',
  mouse: 'Мышь',
  insect: 'Насекомое',
  rats: 'Крысы',
  mice: 'Мыши',
  insects: 'Насекомые',

  // Trap statuses
  active: 'Активна',
  inactive: 'Неактивна',
  maintenance: 'На обслуживании',
  faulty: 'Неисправна',

  // Gateway related
  gatewayName: 'Название шлюза',
  gatewayStatus: 'Статус шлюза',
  lastSeen: 'Последняя активность',
  connectedTraps: 'Подключенные ловушки',
  gateway: 'Шлюз',

  // Gateway statuses
  online: 'Онлайн',
  offline: 'Оффлайн',

  // Customer related
  customerName: 'Название клиента',
  customerType: 'Тип клиента',
  customerStatus: 'Статус клиента',
  email: 'Email',
  phone: 'Телефон',
  taxNumber: 'ИНН / Налоговый номер',
  billingAddress: 'Адрес для выставления счетов',
  notes: 'Примечания',
  customer: 'Клиент',

  // Customer types
  individual: 'Физическое лицо',
  company: 'Компания',

  // Facility related
  facilityName: 'Название объекта',
  facilityType: 'Тип объекта',
  facilityStatus: 'Статус объекта',
  contactPerson: 'Контактное лицо',
  contactPhone: 'Телефон',
  contactEmail: 'Email',
  area: 'Площадь',
  description: 'Описание',
  street: 'Улица',
  city: 'Город',
  postalCode: 'Почтовый индекс',
  country: 'Страна',

  // Facility types
  warehouse: 'Склад',
  restaurant: 'Ресторан',
  office: 'Офис',
  retail: 'Розница',
  industrial: 'Производство',

  // Event related
  caughtAt: 'Время отлова',
  signalStrength: 'Сила сигнала',
  rssi: 'RSSI',
  metadata: 'Метаданные',
  temperature: 'Температура',
  humidity: 'Влажность',

  // Statistics
  total: 'Всего',
  totalTraps: 'Всего ловушек',
  activeTraps: 'Активные ловушки',
  inactiveTraps: 'Неактивные ловушки',
  maintenanceTraps: 'На обслуживании',
  faultyTraps: 'Неисправные',
  onlineGateways: 'Онлайн',
  offlineGateways: 'Оффлайн',
  lowBattery: 'Низкий заряд',
  statistics: 'Статистика',
  byType: 'По типам',
  byStatus: 'По статусу',

  // Actions
  create: 'Создать',
  createCustomer: 'Создать клиента',
  createTrap: 'Создать ловушку',
  createGateway: 'Создать шлюз',
  createFacility: 'Создать объект',
  edit: 'Редактировать',
  editCustomer: 'Редактировать клиента',
  editTrap: 'Редактировать ловушку',
  editGateway: 'Редактировать шлюз',
  editFacility: 'Редактировать объект',
  delete: 'Удалить',
  deleteCustomer: 'Удалить клиента',
  save: 'Сохранить',
  cancel: 'Отмена',
  view: 'Просмотр',
  viewDetails: 'Посмотреть детали',
  filter: 'Фильтр',
  search: 'Поиск',
  refresh: 'Обновить',
  add: 'Добавить',
  close: 'Закрыть',
  back: 'Назад',

  // Form validation
  required: 'Поле обязательно для заполнения',
  invalidFormat: 'Неверный формат',
  minLength: 'Минимальная длина',
  maxLength: 'Максимальная длина',

  // Messages
  deleteConfirm: 'Вы уверены, что хотите удалить?',
  deleteCustomerConfirm: 'Вы уверены, что хотите удалить этого клиента?',
  deleteTrapConfirm: 'Вы уверены, что хотите удалить эту ловушку?',
  deleteGatewayConfirm: 'Вы уверены, что хотите удалить этот шлюз?',
  deleteFacilityConfirm: 'Вы уверены, что хотите удалить этот объект?',
  saveSuccess: 'Успешно сохранено',
  deleteSuccess: 'Успешно удалено',
  createSuccess: 'Успешно создано',
  updateSuccess: 'Успешно обновлено',
  error: 'Произошла ошибка',
  loading: 'Загрузка...',
  noData: 'Нет данных',
  noCustomers: 'Нет клиентов. Создайте первого клиента',
  noTraps: 'Нет ловушек. Создайте первую ловушку',
  noGateways: 'Нет шлюзов. Создайте первый шлюз',
  noFacilities: 'Нет объектов. Создайте первый объект',
  noEvents: 'Нет событий',

  // Time periods
  today: 'Сегодня',
  yesterday: 'Вчера',
  last7Days: 'Последние 7 дней',
  last30Days: 'Последние 30 дней',
  thisMonth: 'Этот месяц',
  lastMonth: 'Прошлый месяц',
  custom: 'Настроить',

  // Other
  yes: 'Да',
  no: 'Нет',
  all: 'Все',
  none: 'Нет',
  details: 'Детали',
  history: 'История',
  chart: 'График',
  table: 'Таблица',
  map: 'Карта',
}

export const STATUS_COLORS: Record<string, string> = {
  active: 'success',
  inactive: 'gray',
  maintenance: 'warning',
  faulty: 'error',
  online: 'success',
  offline: 'error',
}

export const TRAP_TYPE_LABELS: Record<string, string> = {
  rat: LABELS.rat,
  mouse: LABELS.mouse,
  insect: LABELS.insect,
}

export const TRAP_STATUS_LABELS: Record<string, string> = {
  active: LABELS.active,
  inactive: LABELS.inactive,
  maintenance: LABELS.maintenance,
  faulty: LABELS.faulty,
}

export const GATEWAY_STATUS_LABELS: Record<string, string> = {
  online: LABELS.online,
  offline: LABELS.offline,
  maintenance: LABELS.maintenance,
}

export const FACILITY_TYPE_LABELS: Record<string, string> = {
  warehouse: LABELS.warehouse,
  restaurant: LABELS.restaurant,
  office: LABELS.office,
  retail: LABELS.retail,
  industrial: LABELS.industrial,
}

export const FACILITY_STATUS_LABELS: Record<string, string> = {
  active: LABELS.active,
  inactive: LABELS.inactive,
}

export const CUSTOMER_TYPE_LABELS: Record<string, string> = {
  individual: LABELS.individual,
  company: LABELS.company,
}

export const CUSTOMER_STATUS_LABELS: Record<string, string> = {
  active: LABELS.active,
  inactive: LABELS.inactive,
}
