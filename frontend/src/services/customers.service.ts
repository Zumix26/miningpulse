import apiClient from './api'
import type {
  Customer,
  CustomerWithFacilities,
  CreateCustomerDto,
  UpdateCustomerDto,
  Facility,
  ApiGetResponse,
} from '@/types/api-helpers'

export const customersService = {
  async getAll(): Promise<Customer[]> {
    const response = await apiClient.get<Customer[]>('/v1/customers')
    return response.data
  },

  async getById(id: string): Promise<CustomerWithFacilities> {
    const response = await apiClient.get<CustomerWithFacilities>(`/v1/customers/${id}`)
    return response.data
  },

  async create(data: CreateCustomerDto): Promise<Customer> {
    const response = await apiClient.post<Customer>('/v1/customers', data)
    return response.data
  },

  async update(id: string, data: UpdateCustomerDto): Promise<Customer> {
    const response = await apiClient.put<Customer>(`/v1/customers/${id}`, data)
    return response.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/customers/${id}`)
  },

  async getFacilities(id: string): Promise<Facility[]> {
    const response = await apiClient.get<Facility[]>(`/v1/customers/${id}/facilities`)
    return response.data
  },
}
