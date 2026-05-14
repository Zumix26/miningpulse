/**
 * Gateway types
 * Now using API-generated types for better type safety
 */

// Re-export API types
export type {
  Gateway,
  CreateGatewayDto,
  UpdateGatewayDto,
} from './api-helpers'

// Additional types for specific use cases
export type GatewayStatus = 'online' | 'offline' | 'maintenance'

export interface GatewayLocation {
  latitude: number
  longitude: number
}

// Frontend-specific types
export interface GatewayStatistics {
  total: number
  online: number
  offline: number
  maintenance: number
}
