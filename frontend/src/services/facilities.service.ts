import apiClient from './api'
import type {
  Facility,
  FacilityWithGateways,
  CreateFacilityDto,
  UpdateFacilityDto,
  Gateway,
} from '@/types/api-helpers'

export const facilitiesService = {
  async getAll(): Promise<Facility[]> {
    const response = await apiClient.get<Facility[]>('/v1/facilities')
    return response.data
  },

  async getById(id: string): Promise<FacilityWithGateways> {
    const response = await apiClient.get<FacilityWithGateways>(`/v1/facilities/${id}`)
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

  async getGateways(id: string): Promise<Gateway[]> {
    const response = await apiClient.get<Gateway[]>(`/v1/facilities/${id}/gateways`)
    return response.data
  },
}
