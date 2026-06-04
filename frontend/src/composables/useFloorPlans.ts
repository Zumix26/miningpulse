import { ref } from 'vue'
import { floorPlansService } from '@/services/floor-plans.service'
import type { FloorPlan, FloorPlanDevice } from '@/types/floor-plan.types'

export function useFloorPlans() {
  const floorPlans = ref<FloorPlan[]>([])
  const devices = ref<FloorPlanDevice[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchByBuilding = async (buildingId: string) => {
    loading.value = true
    error.value = null
    try {
      floorPlans.value = await floorPlansService.getByBuilding(buildingId) ?? []
    } catch {
      error.value = 'Ошибка загрузки планов'
    } finally {
      loading.value = false
    }
  }

  const fetchDevices = async (floorPlanId: string) => {
    devices.value = await floorPlansService.getDevices(floorPlanId) ?? []
  }

  const uploadPlan = async (buildingId: string, name: string, image: File) => {
    const plan = await floorPlansService.upload(buildingId, name, image)
    floorPlans.value.push(plan)
    return plan
  }

  const deletePlan = async (id: string) => {
    await floorPlansService.delete(id)
    floorPlans.value = floorPlans.value.filter((p) => p.id !== id)
  }

  const placeDevice = async (deviceId: string, floorPlanId: string, x: number, y: number) => {
    await floorPlansService.placeDevice(deviceId, floorPlanId, x, y)
    devices.value = await floorPlansService.getDevices(floorPlanId)
  }

  const removeDevice = async (deviceId: string, floorPlanId: string) => {
    await floorPlansService.placeDevice(deviceId, null, null, null)
    devices.value = devices.value.filter((d) => d.id !== deviceId)
  }

  return {
    floorPlans,
    devices,
    loading,
    error,
    fetchByBuilding,
    fetchDevices,
    uploadPlan,
    deletePlan,
    placeDevice,
    removeDevice,
  }
}