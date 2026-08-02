import apiClient from './api'
import type { IncidentEvent, IncidentEventFilters, IncidentStat } from '@/types/incident-event.types'

export const incidentEventsService = {
  async getAll(filters?: IncidentEventFilters): Promise<IncidentEvent[]> {
    const response = await apiClient.get<IncidentEvent[]>('/v1/incident-events', { params: filters })
    return response.data
  },

  async getBySensorNodeId(
    sensorNodeId: string,
    filters?: Omit<IncidentEventFilters, 'sensor_node_id'>,
  ): Promise<IncidentEvent[]> {
    const response = await apiClient.get<IncidentEvent[]>(
      `/v1/rack-sensor-nodes/${sensorNodeId}/incidents`,
      { params: filters },
    )
    return response.data
  },

  async getStatsBySensorNodeId(sensorNodeId: string): Promise<IncidentStat[]> {
    const response = await apiClient.get<IncidentStat[]>(
      `/v1/rack-sensor-nodes/${sensorNodeId}/incidents/stats`,
    )
    return response.data
  },

  async create(data: Partial<IncidentEvent>): Promise<IncidentEvent> {
    const response = await apiClient.post<IncidentEvent>('/v1/incident-events', data)
    return response.data
  },
}
