export interface Gateway {
  id: string
  hardware_id: string
  building_id: string | null
  type: 'gateway'
  status: 'online' | 'offline' | 'maintenance'
  last_seen_at: string | null
  created_at: string
  updated_at: string
}

export interface CreateGatewayDto {
  hardware_id: string
  building_id?: string | null
}

export interface UpdateGatewayDto {
  building_id?: string | null
}

export interface GatewayStatistics {
  total: number
  online: number
  offline: number
  maintenance: number
}