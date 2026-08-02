import { ref } from 'vue'
import { facilitiesService } from '@/services/facilities.service'
import type { Facility, CreateFacilityDto, UpdateFacilityDto } from '@/types/facility.types'

export function useFacilities() {
  const facilities = ref<Facility[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchFacilities = async (siteId?: string) => {
    loading.value = true
    error.value = null
    try {
      facilities.value = await facilitiesService.getAll(siteId)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки объектов'
    } finally {
      loading.value = false
    }
  }

  const createFacility = async (data: CreateFacilityDto) => {
    loading.value = true
    error.value = null
    try {
      const created = await facilitiesService.create(data)
      facilities.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания объекта'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateFacility = async (id: string, data: UpdateFacilityDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await facilitiesService.update(id, data)
      const index = facilities.value.findIndex((f) => f.id === id)
      if (index !== -1) facilities.value[index] = updated
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления объекта'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteFacility = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await facilitiesService.delete(id)
      facilities.value = facilities.value.filter((f) => f.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления объекта'
      throw e
    } finally {
      loading.value = false
    }
  }

  return {
    facilities,
    loading,
    error,
    fetchFacilities,
    createFacility,
    updateFacility,
    deleteFacility,
  }
}
