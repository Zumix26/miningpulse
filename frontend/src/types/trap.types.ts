/**
 * Trap types
 * Now using API-generated types for better type safety
 */

// Re-export API types
export type {
  Trap,
  CreateTrapDto,
  UpdateTrapDto,
} from './api-helpers'

// Additional types for specific use cases
export type TrapType = 'rat' | 'mouse' | 'insect'
export type TrapStatus = 'active' | 'inactive' | 'maintenance' | 'faulty'

export interface TrapLocation {
  latitude: number
  longitude: number
}

// Frontend-specific types
export interface TrapStatistics {
  total: number
  by_status: {
    active: number
    inactive: number
    maintenance: number
    faulty: number
  }
  by_type: {
    rat: number
    mouse: number
    insect: number
  }
  total_catches: number
  low_battery_count: number
}
