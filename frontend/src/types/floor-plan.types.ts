export interface FloorPlan {
  id: string
  building_id: string
  name: string
  image_url: string
  created_at: string
}

export interface FloorPlanDevice {
  id: string
  hardware_id: string
  type: 'mouse_trap' | 'photo_trap' | 'gateway'
  status: string
  x_coord: number
  y_coord: number
}

export interface CreateFloorPlanDto {
  name: string
  image: File
}