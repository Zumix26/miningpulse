/**
 * Facility types
 * Now using API-generated types for better type safety
 */

// Re-export API types
export type {
  Facility,
  FacilityWithGateways,
  CreateFacilityDto,
  UpdateFacilityDto,
} from './api-helpers'

// Additional types for specific use cases
export type FacilityType = 'warehouse' | 'restaurant' | 'office' | 'retail' | 'industrial'
export type FacilityStatus = 'active' | 'inactive'

export interface FacilityAddress {
  street: string
  city: string
  postal_code: string
  country: string
}

// Frontend-specific types
export interface FacilityFilters {
  status?: FacilityStatus
  type?: FacilityType
  search?: string
}

export interface FacilityStatistics {
  total: number
  active: number
  inactive: number
  byType: {
    warehouse: number
    restaurant: number
    office: number
    retail: number
    industrial: number
  }
}
