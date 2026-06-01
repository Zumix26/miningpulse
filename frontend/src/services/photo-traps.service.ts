import apiClient from './api'
import type { PhotoTrap, CreatePhotoTrapDto } from '@/types/photo-trap.types'

export const photoTrapsService = {
  async getAll(): Promise<PhotoTrap[]> {
    const response = await apiClient.get<PhotoTrap[]>('/v1/photo-traps')
    return (response.data as PhotoTrap[]).map((t) => ({ ...t, device_type: 'photo_trap' as const }))
  },

  async create(data: CreatePhotoTrapDto): Promise<PhotoTrap> {
    const response = await apiClient.post<PhotoTrap>('/v1/photo-traps', data)
    return { ...response.data, device_type: 'photo_trap' as const }
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/photo-traps/${id}`)
  },
}