import apiClient from './api'
import type { VisionNode, CreateVisionNodeDto } from '@/types/vision-node.types'

export const visionNodesService = {
  async getAll(): Promise<VisionNode[]> {
    const response = await apiClient.get<VisionNode[]>('/v1/vision-nodes')
    return (response.data as VisionNode[]).map((n) => ({ ...n, device_type: 'vision_node' as const }))
  },

  async create(data: CreateVisionNodeDto): Promise<VisionNode> {
    const response = await apiClient.post<VisionNode>('/v1/vision-nodes', data)
    return { ...response.data, device_type: 'vision_node' as const }
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/vision-nodes/${id}`)
  },
}
