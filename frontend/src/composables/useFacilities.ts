import { ref, computed } from 'vue'
import { facilitiesService } from '@/services/facilities.service'
import type {
  Facility,
  FacilityWithGateways,
  CreateFacilityDto,
  UpdateFacilityDto,
  FacilityFilters,
} from '@/types/facility.types'

export function useFacilities() {
  const facilities = ref<Facility[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchFacilities = async (filters?: FacilityFilters) => {
    loading.value = true
    error.value = null
    try {
      facilities.value = await facilitiesService.getAll(filters)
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
      const newFacility = await facilitiesService.create(data)
      facilities.value.push(newFacility)
      return newFacility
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
      if (index !== -1) {
        facilities.value[index] = updated
      }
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

  const activeFacilities = computed(() => facilities.value.filter((f) => f.status === 'active'))

  const inactiveFacilities = computed(() =>
    facilities.value.filter((f) => f.status === 'inactive'),
  )

  const facilitiesByType = computed(() => {
    const byType: Record<string, Facility[]> = {
      warehouse: [],
      restaurant: [],
      office: [],
      retail: [],
      industrial: [],
    }

    facilities.value.forEach((facility) => {
      if (byType[facility.type]) {
        byType[facility.type].push(facility)
      }
    })

    return byType
  })

  const statistics = computed(() => ({
    total: facilities.value.length,
    active: activeFacilities.value.length,
    inactive: inactiveFacilities.value.length,
    byType: {
      warehouse: facilitiesByType.value.warehouse.length,
      restaurant: facilitiesByType.value.restaurant.length,
      office: facilitiesByType.value.office.length,
      retail: facilitiesByType.value.retail.length,
      industrial: facilitiesByType.value.industrial.length,
    },
  }))

  return {
    facilities,
    loading,
    error,
    fetchFacilities,
    createFacility,
    updateFacility,
    deleteFacility,
    activeFacilities,
    inactiveFacilities,
    facilitiesByType,
    statistics,
  }
}
