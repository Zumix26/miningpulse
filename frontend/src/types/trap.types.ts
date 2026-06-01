export type ConnectionType = 'network' | 'gateway'
export type TrapStatus = 'verified' | 'assigned' | 'active' | 'inactive'
export type TrapDeviceType = 'mouse_trap' | 'photo_trap'

export interface Trap {
  id: string
  hardware_id: string
  device_type: 'mouse_trap'
  status: TrapStatus
  connection_type: ConnectionType
  gateway_id: string | null
  building_id: string | null
  last_seen_at: string | null
}

export interface CreateTrapDto {
  device_type: TrapDeviceType
  hardware_id: string
  connection_type: ConnectionType
  gateway_id?: string | null
}

export interface UpdateTrapDto {
  connection_type?: ConnectionType
  gateway_id?: string | null
  building_id?: string | null
}