export interface FacilityStats {
  rack_sensor_nodes: number
  vision_nodes: number
  gateways: number
  offline_count: number
  total_incidents: number
}

export interface Facility {
  id: string
  site_id: string
  name: string
  address: string
  created_at: string
  updated_at: string
  stats?: FacilityStats
}

export interface CreateFacilityDto {
  site_id: string
  name: string
  address: string
}

export interface UpdateFacilityDto {
  name?: string
  address?: string
  site_id?: string
}
