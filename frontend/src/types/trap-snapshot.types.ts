export interface TrapSnapshot {
  id: string
  trap_id: string
  photo_url: string
  file_size: number
  captured_at: string
  ai_result: Record<string, unknown> | null
  created_at: string
}