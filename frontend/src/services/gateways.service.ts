import apiClient from './api'
import type { Gateway, CreateGatewayDto, UpdateGatewayDto } from '@/types/gateway.types'

export const gatewaysService = {
  async getAll(): Promise<Gateway[]> {
    const response = await apiClient.get<Gateway[]>('/v1/gateways')
    return response.data
  },

  async getById(id: string): Promise<Gateway> {
    const response = await apiClient.get<Gateway>(`/v1/gateways/${id}`)
    return response.data
  },

  async create(data: CreateGatewayDto): Promise<Gateway> {
    const response = await apiClient.post<Gateway>('/v1/gateways', data)
    return response.data
  },

  async update(id: string, data: UpdateGatewayDto): Promise<Gateway> {
    const response = await apiClient.put<Gateway>(`/v1/gateways/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/gateways/${id}`)
  },
}