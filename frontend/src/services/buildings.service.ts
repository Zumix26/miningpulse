import apiClient from './api'
import type { Building, CreateBuildingDto, UpdateBuildingDto } from '@/types/building.types'

export const buildingsService = {
  async getAll(branchId?: string): Promise<Building[]> {
    const params = branchId ? { branch_id: branchId } : {}
    const response = await apiClient.get<Building[]>('/v1/buildings', { params })
    return response.data
  },

  async getById(id: string): Promise<Building> {
    const response = await apiClient.get<Building>(`/v1/buildings/${id}`)
    return response.data
  },

  async create(data: CreateBuildingDto): Promise<Building> {
    const response = await apiClient.post<Building>('/v1/buildings', data)
    return response.data
  },

  async update(id: string, data: UpdateBuildingDto): Promise<Building> {
    const response = await apiClient.put<Building>(`/v1/buildings/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/buildings/${id}`)
  },
}