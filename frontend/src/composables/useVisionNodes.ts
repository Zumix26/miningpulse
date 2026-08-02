import { ref } from 'vue'
import { visionNodesService } from '@/services/vision-nodes.service'
import type { VisionNode, CreateVisionNodeDto } from '@/types/vision-node.types'

export function useVisionNodes() {
  const visionNodes = ref<VisionNode[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchVisionNodes = async () => {
    loading.value = true
    error.value = null
    try {
      visionNodes.value = await visionNodesService.getAll()
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки узлов видеофиксации'
    } finally {
      loading.value = false
    }
  }

  const createVisionNode = async (data: CreateVisionNodeDto): Promise<VisionNode> => {
    loading.value = true
    error.value = null
    try {
      const created = await visionNodesService.create(data)
      visionNodes.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания узла видеофиксации'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteVisionNode = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await visionNodesService.delete(id)
      visionNodes.value = visionNodes.value.filter((n) => n.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления узла видеофиксации'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { visionNodes, loading, error, fetchVisionNodes, createVisionNode, deleteVisionNode }
}
