import apiClient from './api'
import type { VisionCapture, VisionCaptureStat } from '@/types/vision-capture.types'

export const visionCapturesService = {
  async getByVisionNodeId(visionNodeId: string): Promise<VisionCapture[]> {
    const response = await apiClient.get<VisionCapture[]>(`/v1/vision-nodes/${visionNodeId}/captures`)
    return response.data
  },

  async getStatsByVisionNodeId(visionNodeId: string): Promise<VisionCaptureStat[]> {
    const response = await apiClient.get<VisionCaptureStat[]>(
      `/v1/vision-nodes/${visionNodeId}/captures/stats`,
    )
    return response.data
  },

  async create(data: Partial<VisionCapture>): Promise<VisionCapture> {
    const response = await apiClient.post<VisionCapture>('/v1/vision-captures', data)
    return response.data
  },
}
