import apiClient from './api'
import type { TrapPhoto } from '@/types/trap-photo.types'

export const trapPhotosService = {
  async getByTrapId(trapId: string): Promise<TrapPhoto[]> {
    const response = await apiClient.get<TrapPhoto[]>(`/v1/traps/${trapId}/photos`)
    return response.data
  },

  async upload(trapId: string, imageBlob: Blob): Promise<TrapPhoto> {
    const form = new FormData()
    const filename = `trap_${trapId}_${Date.now()}.jpg`
    form.append('photo', imageBlob, filename)
    form.append('captured_at', new Date().toISOString())

    const response = await apiClient.post<TrapPhoto>(`/v1/traps/${trapId}/photos`, form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    return response.data
  },
}
