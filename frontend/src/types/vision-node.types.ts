export interface VisionNode {
  id: string
  hardware_id: string
  status: string
  last_capture_at: string | null
  device_type: 'vision_node'
}

export interface CreateVisionNodeDto {
  hardware_id: string
}
