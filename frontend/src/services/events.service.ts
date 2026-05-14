import apiClient from './api'
import type { Event, CreateEventDto } from '@/types/api-helpers'

export const eventsService = {
  async getAll(): Promise<Event[]> {
    const response = await apiClient.get<Event[]>('/v1/trap-events')
    return response.data
  },

  async create(data: CreateEventDto): Promise<Event> {
    const response = await apiClient.post<Event>('/v1/trap-events', data)
    return response.data
  },

  // Для тестирования - создать событие с тестовыми данными
  async triggerTest(trapId: string): Promise<Event> {
    const response = await apiClient.post<Event>(`/v1/traps/${trapId}/test-trigger`)
    return response.data
  },
}
