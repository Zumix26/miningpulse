export interface Branch {
  id: string
  customer_id: string
  name: string
  created_at: string
  updated_at: string
}

export interface CreateBranchDto {
  customer_id: string
  name: string
}

export interface UpdateBranchDto {
  name?: string
}