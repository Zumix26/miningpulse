import apiClient from './api'
import type { RackSensorNode, CreateRackSensorNodeDto } from '@/types/rack-sensor-node.types'

export const rackSensorNodesService = {
  async getAll(): Promise<RackSensorNode[]> {
    const response = await apiClient.get<RackSensorNode[]>('/v1/rack-sensor-nodes')
    return (response.data as RackSensorNode[]).map((n) => ({
      ...n,
      device_type: 'rack_sensor_node' as const,
    }))
  },

  async create(data: CreateRackSensorNodeDto): Promise<RackSensorNode> {
    const response = await apiClient.post<RackSensorNode>('/v1/rack-sensor-nodes', data)
    return { ...response.data, device_type: 'rack_sensor_node' as const }
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/rack-sensor-nodes/${id}`)
  },
}
