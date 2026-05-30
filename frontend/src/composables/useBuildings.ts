import { ref } from 'vue'
import { buildingsService } from '@/services/buildings.service'
import type { Building, CreateBuildingDto, UpdateBuildingDto } from '@/types/building.types'

export function useBuildings() {
  const buildings = ref<Building[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchBuildings = async (branchId?: string) => {
    loading.value = true
    error.value = null
    try {
      buildings.value = await buildingsService.getAll(branchId)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки зданий'
    } finally {
      loading.value = false
    }
  }

  const createBuilding = async (data: CreateBuildingDto) => {
    loading.value = true
    error.value = null
    try {
      const created = await buildingsService.create(data)
      buildings.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания здания'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateBuilding = async (id: string, data: UpdateBuildingDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await buildingsService.update(id, data)
      const index = buildings.value.findIndex((b) => b.id === id)
      if (index !== -1) buildings.value[index] = updated
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления здания'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteBuilding = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await buildingsService.delete(id)
      buildings.value = buildings.value.filter((b) => b.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления здания'
      throw e
    } finally {
      loading.value = false
    }
  }

  return {
    buildings,
    loading,
    error,
    fetchBuildings,
    createBuilding,
    updateBuilding,
    deleteBuilding,
  }
}
