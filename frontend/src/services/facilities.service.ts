import apiClient from './api'
import type { Facility, CreateFacilityDto, UpdateFacilityDto } from '@/types/facility.types'

export const facilitiesService = {
  async getAll(siteId?: string): Promise<Facility[]> {
    const params = siteId ? { site_id: siteId } : {}
    const response = await apiClient.get<Facility[]>('/v1/facilities', { params })
    return response.data
  },

  async getById(id: string): Promise<Facility> {
    const response = await apiClient.get<Facility>(`/v1/facilities/${id}`)
    return response.data
  },

  async create(data: CreateFacilityDto): Promise<Facility> {
    const response = await apiClient.post<Facility>('/v1/facilities', data)
    return response.data
  },

  async update(id: string, data: UpdateFacilityDto): Promise<Facility> {
    const response = await apiClient.put<Facility>(`/v1/facilities/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/facilities/${id}`)
  },
}
