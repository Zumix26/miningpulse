export interface Building {
  id: string
  branch_id: string
  name: string
  address: string
  created_at: string
  updated_at: string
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