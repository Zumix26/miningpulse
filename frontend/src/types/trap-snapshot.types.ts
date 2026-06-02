export interface TrapSnapshot {
  id: string
  trap_id: string
  photo_url: string
  file_size: number
  captured_at: string
  insect_count: number | null
  created_at: string
}

export interface InsectCountStat {
  date: string
  total: number
}

export interface RodentCatchStat {
  date: string
  total: number
}