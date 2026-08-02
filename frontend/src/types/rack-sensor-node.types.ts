export type RackSensorNodeStatus = 'verified' | 'assigned' | 'active' | 'inactive'

export interface RackSensorNode {
  id: string
  hardware_id: string
  status: RackSensorNodeStatus
  device_type: 'rack_sensor_node'
}

export interface CreateRackSensorNodeDto {
  hardware_id: string
}
