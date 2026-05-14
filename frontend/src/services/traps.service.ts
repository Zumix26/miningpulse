import apiClient from './api'
import type { Trap, CreateTrapDto, UpdateTrapDto } from '@/types/api-helpers'

export const trapsService = {
  async getAll(): Promise<Trap[]> {
    const response = await apiClient.get<Trap[]>('/v1/traps')
    return response.data
  },

  async getById(id: string): Promise<Trap> {
    const response = await apiClient.get<Trap>(`/v1/traps/${id}`)
    return response.data
  },

  async create(data: CreateTrapDto): Promise<Trap> {
    const response = await apiClient.post<Trap>('/v1/traps', data)
    return response.data
  },

  async update(id: string, data: UpdateTrapDto): Promise<Trap> {
    const response = await apiClient.put<Trap>(`/v1/traps/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/traps/${id}`)
  },
}
