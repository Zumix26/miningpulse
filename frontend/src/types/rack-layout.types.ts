export interface RackLayout {
  id: string
  facility_id: string
  name: string
  image_url: string
  created_at: string
}

export interface RackLayoutDevice {
  id: string
  hardware_id: string
  type: 'rack_sensor_node' | 'vision_node' | 'gateway'
  status: string
  x_coord: number
  y_coord: number
}

export interface CreateRackLayoutDto {
  name: string
  image: File
}
