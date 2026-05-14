/**
 * Event types
 * Now using API-generated types for better type safety
 */

// Re-export API types
export type { Event } from './api-helpers'

// Alias for backwards compatibility
export type { Event as TrapEvent } from './api-helpers'

// Frontend-specific types
export interface EventMetadata {
  temperature?: number
  humidity?: number
  trap_triggered?: boolean
  sensor_data?: Record<string, any>
}

export interface EventFilters {
  trap_id?: string
  start_date?: string
  end_date?: string
  limit?: number
  offset?: number
}

export interface TimeSeriesData {
  dates: string[]
  counts: number[]
}
