import type { ConnectionType, TrapStatus } from './trap.types'

export interface PhotoTrap {
  id: string
  hardware_id: string
  connection_type: ConnectionType
  gateway_id: string | null
  status: TrapStatus
  last_photo_at: string | null
  device_type: 'photo_trap'
}

export interface CreatePhotoTrapDto {
  hardware_id: string
  connection_type: ConnectionType
  gateway_id?: string | null
}