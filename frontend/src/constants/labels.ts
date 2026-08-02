export const CUSTOMER_TYPE_LABELS: Record<string, string> = {
  individual: 'Физическое лицо',
  company: 'Компания',
}

export const CUSTOMER_STATUS_LABELS: Record<string, string> = {
  active: 'Активен',
  inactive: 'Неактивен',
}

export const GATEWAY_STATUS_LABELS: Record<string, string> = {
  online: 'Онлайн',
  offline: 'Оффлайн',
  maintenance: 'На обслуживании',
}

export const NODE_STATUS_LABELS: Record<string, string> = {
  verified: 'Проверен',
  assigned: 'Назначен',
  active: 'Активен',
  inactive: 'Неактивен',
}

export const INCIDENT_TYPE_LABELS: Record<string, string> = {
  overheat: 'Перегрев',
  smoke: 'Дым',
  intrusion: 'Несанкционированный доступ',
}

export const CONFIRMATION_STATUS_LABELS: Record<string, string> = {
  pending: 'Ожидает подтверждения',
  confirmed: 'Подтверждено',
  false_positive: 'Ложное срабатывание',
  resolved: 'Устранено',
}

export const STATUS_COLORS: Record<string, string> = {
  active: 'success',
  inactive: 'gray',
  online: 'success',
  offline: 'error',
  maintenance: 'warning',
  verified: 'blue',
  assigned: 'purple',
  overheat: 'error',
  smoke: 'warning',
  intrusion: 'blue',
  pending: 'warning',
  confirmed: 'error',
  false_positive: 'gray',
  resolved: 'success',
}
