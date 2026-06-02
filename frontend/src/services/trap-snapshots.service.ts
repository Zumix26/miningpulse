import apiClient from './api'
import type { InsectCountStat, RodentCatchStat, TrapSnapshot } from '@/types/trap-snapshot.types'

export const trapSnapshotsService = {
  async getByTrapId(trapId: string): Promise<TrapSnapshot[]> {
    const response = await apiClient.get<TrapSnapshot[]>(`/v1/traps/${trapId}/snapshots`)
    return response.data
  },

  async getInsectStats(trapId: string): Promise<InsectCountStat[]> {
    const response = await apiClient.get<InsectCountStat[]>(`/v1/traps/${trapId}/snapshots/stats`)
    return response.data
  },

  async getRodentCatchStats(trapId: string): Promise<RodentCatchStat[]> {
    const response = await apiClient.get<RodentCatchStat[]>(`/v1/traps/${trapId}/events/stats`)
    return response.data
  },
}