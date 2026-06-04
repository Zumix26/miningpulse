export interface BuildingStats {
  mouse_traps: number
  photo_traps: number
  gateways: number
  offline_count: number
  total_catches: number
}

export interface Building {
  id: string
  branch_id: string
  name: string
  address: string
  created_at: string
  updated_at: string
  stats?: BuildingStats
}

export interface CreateBuildingDto {
  branch_id: string
  name: string
  address: string
}

export interface UpdateBuildingDto {
  name?: string
  address?: string
  branch_id?: string
}