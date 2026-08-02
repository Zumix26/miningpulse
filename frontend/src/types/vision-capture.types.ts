export type DetectionType = 'overheat' | 'smoke' | 'intrusion' | null

export interface VisionCapture {
  id: string
  vision_node_id: string
  photo_url: string
  file_size: number
  captured_at: string
  detection_type: DetectionType
  confidence: number | null
  created_at: string
}

export interface VisionCaptureStat {
  date: string
  total: number
}
