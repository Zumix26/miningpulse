import type { TrapStatus } from './trap.types'

export interface PhotoTrap {
  id: string
  hardware_id: string
  status: TrapStatus
  last_photo_at: string | null
  device_type: 'photo_trap'
}

export interface CreatePhotoTrapDto {
  hardware_id: string
}