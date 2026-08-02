export interface Site {
  id: string
  customer_id: string
  name: string
  created_at: string
  updated_at: string
}

export interface CreateSiteDto {
  customer_id: string
  name: string
}

export interface UpdateSiteDto {
  name?: string
}
