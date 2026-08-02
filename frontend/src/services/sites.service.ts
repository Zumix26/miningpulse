import apiClient from './api'
import type { Site, CreateSiteDto, UpdateSiteDto } from '@/types/site.types'

export const sitesService = {
  async getAll(customerId?: string): Promise<Site[]> {
    const params = customerId ? { customer_id: customerId } : {}
    const response = await apiClient.get<Site[]>('/v1/sites', { params })
    return response.data
  },

  async getById(id: string): Promise<Site> {
    const response = await apiClient.get<Site>(`/v1/sites/${id}`)
    return response.data
  },

  async create(data: CreateSiteDto): Promise<Site> {
    const response = await apiClient.post<Site>('/v1/sites', data)
    return response.data
  },

  async update(id: string, data: UpdateSiteDto): Promise<Site> {
    const response = await apiClient.put<Site>(`/v1/sites/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/sites/${id}`)
  },
}
