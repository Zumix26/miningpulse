import { ref, computed } from 'vue'
import { gatewaysService } from '@/services/gateways.service'
import type { Gateway, CreateGatewayDto, UpdateGatewayDto } from '@/types/gateway.types'

export function useGateways() {
  const gateways = ref<Gateway[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchGateways = async () => {
    loading.value = true
    error.value = null
    try {
      gateways.value = await gatewaysService.getAll()
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки шлюзов'
    } finally {
      loading.value = false
    }
  }

  const createGateway = async (data: CreateGatewayDto) => {
    loading.value = true
    error.value = null
    try {
      const newGateway = await gatewaysService.create(data)
      gateways.value.push(newGateway)
      return newGateway
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания шлюза'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateGateway = async (id: string, data: UpdateGatewayDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await gatewaysService.update(id, data)
      const index = gateways.value.findIndex((g) => g.id === id)
      if (index !== -1) {
        gateways.value[index] = updated
      }
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления шлюза'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteGateway = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await gatewaysService.delete(id)
      gateways.value = gateways.value.filter((g) => g.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления шлюза'
      throw e
    } finally {
      loading.value = false
    }
  }

  // Computed properties
  const onlineGateways = computed(() =>
    gateways.value.filter((g) => g.status === 'online'),
  )

  const offlineGateways = computed(() =>
    gateways.value.filter((g) => g.status === 'offline'),
  )

  const maintenanceGateways = computed(() =>
    gateways.value.filter((g) => g.status === 'maintenance'),
  )

  // Statistics computed from client-side data
  const statistics = computed(() => ({
    total: gateways.value.length,
    online: onlineGateways.value.length,
    offline: offlineGateways.value.length,
    maintenance: maintenanceGateways.value.length,
  }))

  return {
    gateways,
    loading,
    error,
    fetchGateways,
    createGateway,
    updateGateway,
    deleteGateway,
    onlineGateways,
    offlineGateways,
    maintenanceGateways,
    statistics,
  }
}
