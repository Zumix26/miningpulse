export type IncidentType = 'overheat' | 'smoke' | 'intrusion'

export type ConfirmationStatus = 'pending' | 'confirmed' | 'false_positive' | 'resolved'

export interface IncidentEvent {
  id: string
  sensor_node_id: string
  type: IncidentType
  detected_at: string
  battery_level: number
  rssi: number
  signal_quality?: string
  has_weak_signal?: boolean
  confirmation_status: ConfirmationStatus
  vision_capture_id: string | null
  metadata: Record<string, unknown> | null
  created_at: string
  // Присутствует только в payload вебсокет-события `incident.detected`
  sensor_node?: {
    id: string
    name?: string
  }
}

export interface IncidentEventFilters {
  sensor_node_id?: string
  start_date?: string
  end_date?: string
  limit?: number
  offset?: number
}

export interface IncidentStat {
  date: string
  total: number
}

export interface TimeSeriesData {
  dates: string[]
  counts: number[]
}
