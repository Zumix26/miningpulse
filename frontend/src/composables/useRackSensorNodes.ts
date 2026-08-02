import { ref, computed } from 'vue'
import { rackSensorNodesService } from '@/services/rack-sensor-nodes.service'
import type { RackSensorNode, CreateRackSensorNodeDto } from '@/types/rack-sensor-node.types'

export function useRackSensorNodes() {
  const nodes = ref<RackSensorNode[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchNodes = async () => {
    loading.value = true
    error.value = null
    try {
      nodes.value = await rackSensorNodesService.getAll()
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки узлов датчиков'
    } finally {
      loading.value = false
    }
  }

  const createNode = async (data: CreateRackSensorNodeDto) => {
    loading.value = true
    error.value = null
    try {
      const created = await rackSensorNodesService.create(data)
      nodes.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания узла датчика'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteNode = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await rackSensorNodesService.delete(id)
      nodes.value = nodes.value.filter((n) => n.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления узла датчика'
      throw e
    } finally {
      loading.value = false
    }
  }

  // Computed properties for filtering
  const activeNodes = computed(() => nodes.value.filter((n) => n.status === 'active'))

  const nodesByStatus = computed(() => {
    const byStatus: Record<string, RackSensorNode[]> = {}
    nodes.value.forEach((node) => {
      if (!byStatus[node.status]) {
        byStatus[node.status] = []
      }
      byStatus[node.status].push(node)
    })
    return byStatus
  })

  // Statistics computed from client-side data
  const statistics = computed(() => ({
    total: nodes.value.length,
    by_status: {
      verified: nodes.value.filter((n) => n.status === 'verified').length,
      assigned: nodes.value.filter((n) => n.status === 'assigned').length,
      active: nodes.value.filter((n) => n.status === 'active').length,
      inactive: nodes.value.filter((n) => n.status === 'inactive').length,
    },
  }))

  return {
    nodes,
    loading,
    error,
    fetchNodes,
    createNode,
    deleteNode,
    activeNodes,
    nodesByStatus,
    statistics,
  }
}
