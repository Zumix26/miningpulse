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

export const TRAP_TYPE_LABELS: Record<string, string> = {
  mouse_trap: 'Мышеловка',
  photo_trap: 'Фотоловушка',
}

export const TRAP_STATUS_LABELS: Record<string, string> = {
  verified: 'Проверена',
  assigned: 'Назначена',
  active: 'Активна',
  inactive: 'Неактивна',
}

export const STATUS_COLORS: Record<string, string> = {
  active: 'success',
  inactive: 'gray',
  online: 'success',
  offline: 'error',
  maintenance: 'warning',
  verified: 'blue',
  assigned: 'purple',
}