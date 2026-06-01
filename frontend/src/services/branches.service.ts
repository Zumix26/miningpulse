import apiClient from './api'
import type { Branch, CreateBranchDto, UpdateBranchDto } from '@/types/branch.types'

export const branchesService = {
  async getAll(customerId?: string): Promise<Branch[]> {
    const params = customerId ? { customer_id: customerId } : {}
    const response = await apiClient.get<Branch[]>('/v1/branches', { params })
    return response.data
  },

  async getById(id: string): Promise<Branch> {
    const response = await apiClient.get<Branch>(`/v1/branches/${id}`)
    return response.data
  },

  async create(data: CreateBranchDto): Promise<Branch> {
    const response = await apiClient.post<Branch>('/v1/branches', data)
    return response.data
  },

  async update(id: string, data: UpdateBranchDto): Promise<Branch> {
    const response = await apiClient.put<Branch>(`/v1/branches/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/branches/${id}`)
  },
}