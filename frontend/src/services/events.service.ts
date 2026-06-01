import apiClient from './api'
import type { TrapEvent } from '@/types/event.types'

export const eventsService = {
  async getAll(): Promise<TrapEvent[]> {
    const response = await apiClient.get<TrapEvent[]>('/v1/rodent-catches')
    return response.data
  },

  async create(data: Partial<TrapEvent>): Promise<TrapEvent> {
    const response = await apiClient.post<TrapEvent>('/v1/rodent-catches', data)
    return response.data
  },
}