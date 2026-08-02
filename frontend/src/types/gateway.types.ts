export interface Gateway {
  id: string
  hardware_id: string
  facility_id: string | null
  type: 'gateway'
  status: 'online' | 'offline' | 'maintenance'
  last_seen_at: string | null
  created_at: string
  updated_at: string
  // Присутствует только в ответе на СОЗДАНИЕ шлюза, разово
  secret?: string
}

export interface CreateGatewayDto {
  hardware_id: string
  facility_id?: string | null
}

export interface UpdateGatewayDto {
  facility_id?: string | null
}

export interface GatewayStatistics {
  total: number
  online: number
  offline: number
  maintenance: number
}
