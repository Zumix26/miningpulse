import apiClient from './api'
import type { TrapSnapshot } from '@/types/trap-snapshot.types'

export const trapSnapshotsService = {
  async getByTrapId(trapId: string): Promise<TrapSnapshot[]> {
    const response = await apiClient.get<TrapSnapshot[]>(`/v1/traps/${trapId}/snapshots`)
    return response.data
  },
}