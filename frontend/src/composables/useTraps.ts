import { ref, computed } from 'vue'
import { trapsService } from '@/services/traps.service'
import type { Trap, CreateTrapDto, UpdateTrapDto } from '@/types/trap.types'

export function useTraps() {
  const traps = ref<Trap[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchTraps = async () => {
    loading.value = true
    error.value = null
    try {
      traps.value = await trapsService.getAll()
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки ловушек'
    } finally {
      loading.value = false
    }
  }

  const createTrap = async (data: CreateTrapDto) => {
    loading.value = true
    error.value = null
    try {
      const newTrap = await trapsService.create(data)
      traps.value.push(newTrap)
      return newTrap
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания ловушки'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateTrap = async (id: string, data: UpdateTrapDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await trapsService.update(id, data)
      const index = traps.value.findIndex((t) => t.id === id)
      if (index !== -1) {
        traps.value[index] = updated
      }
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления ловушки'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteTrap = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await trapsService.delete(id)
      traps.value = traps.value.filter((t) => t.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления ловушки'
      throw e
    } finally {
      loading.value = false
    }
  }

  // Computed properties for filtering
  const activeTraps = computed(() => traps.value.filter((t) => t.status === 'active'))

  const trapsByType = computed(() => {
    const byType: Record<string, Trap[]> = {}
    traps.value.forEach((trap) => {
      if (!byType[trap.type]) {
        byType[trap.type] = []
      }
      byType[trap.type].push(trap)
    })
    return byType
  })

  const trapsByStatus = computed(() => {
    const byStatus: Record<string, Trap[]> = {}
    traps.value.forEach((trap) => {
      if (!byStatus[trap.status]) {
        byStatus[trap.status] = []
      }
      byStatus[trap.status].push(trap)
    })
    return byStatus
  })

  const lowBatteryTraps = computed(() =>
    traps.value.filter((t) => t.battery_level < 20),
  )

  // Statistics computed from client-side data
  const statistics = computed(() => ({
    total: traps.value.length,
    by_status: {
      active: traps.value.filter((t) => t.status === 'active').length,
      inactive: traps.value.filter((t) => t.status === 'inactive').length,
      maintenance: traps.value.filter((t) => t.status === 'maintenance').length,
      faulty: traps.value.filter((t) => t.status === 'faulty').length,
    },
    by_type: {
      rat: traps.value.filter((t) => t.type === 'rat').length,
      mouse: traps.value.filter((t) => t.type === 'mouse').length,
      insect: traps.value.filter((t) => t.type === 'insect').length,
    },
    total_catches: traps.value.reduce((sum, t) => sum + t.total_catches, 0),
    low_battery_count: lowBatteryTraps.value.length,
  }))

  return {
    traps,
    loading,
    error,
    fetchTraps,
    createTrap,
    updateTrap,
    deleteTrap,
    activeTraps,
    trapsByType,
    trapsByStatus,
    lowBatteryTraps,
    statistics,
  }
}

