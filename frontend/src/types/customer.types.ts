/**
 * Customer types
 * Now using API-generated types for better type safety
 */

// Re-export API types
export type {
  Customer,
  CustomerWithFacilities,
  CreateCustomerDto,
  UpdateCustomerDto,
} from './api-helpers'

// Additional types for specific use cases
export type CustomerType = 'individual' | 'company'
export type CustomerStatus = 'active' | 'inactive'

// Frontend-specific types
export interface CustomerFilters {
  status?: CustomerStatus
  type?: CustomerType
  search?: string
}

export interface CustomerStatistics {
  total: number
  active: number
  inactive: number
  byType: {
    individual: number
    company: number
  }
}
