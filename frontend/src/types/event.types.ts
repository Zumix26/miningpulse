export interface TrapEvent {
  id: string
  trap_id: string
  caught_at: string
  battery_level: number
  rssi: number
  metadata: Record<string, unknown> | null
  created_at: string
}

export interface EventFilters {
  trap_id?: string
  start_date?: string
  end_date?: string
  limit?: number
  offset?: number
}

export interface TimeSeriesData {
  dates: string[]
  counts: number[]
}