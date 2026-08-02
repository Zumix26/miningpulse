export type CustomerStatus = 'active' | 'inactive'

export interface Customer {
  id: string
  name: string
  email: string
  status: CustomerStatus
}

export interface CreateCustomerDto {
  name: string
  email: string
  status?: CustomerStatus
}

export interface UpdateCustomerDto {
  name?: string
  email?: string
  status?: CustomerStatus
}
