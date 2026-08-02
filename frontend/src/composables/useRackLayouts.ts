import { ref } from 'vue'
import { rackLayoutsService } from '@/services/rack-layouts.service'
import type { RackLayout, RackLayoutDevice } from '@/types/rack-layout.types'

export function useRackLayouts() {
  const rackLayouts = ref<RackLayout[]>([])
  const devices = ref<RackLayoutDevice[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchByFacility = async (facilityId: string) => {
    loading.value = true
    error.value = null
    try {
      rackLayouts.value = await rackLayoutsService.getByFacility(facilityId) ?? []
    } catch {
      error.value = 'Ошибка загрузки планировок'
    } finally {
      loading.value = false
    }
  }

  const fetchDevices = async (rackLayoutId: string) => {
    devices.value = await rackLayoutsService.getDevices(rackLayoutId) ?? []
  }

  const uploadLayout = async (facilityId: string, name: string, image: File) => {
    const layout = await rackLayoutsService.upload(facilityId, name, image)
    rackLayouts.value.push(layout)
    return layout
  }

  const deleteLayout = async (id: string) => {
    await rackLayoutsService.delete(id)
    rackLayouts.value = rackLayouts.value.filter((l) => l.id !== id)
  }

  const placeDevice = async (deviceId: string, rackLayoutId: string, x: number, y: number) => {
    await rackLayoutsService.placeDevice(deviceId, rackLayoutId, x, y)
    devices.value = await rackLayoutsService.getDevices(rackLayoutId)
  }

  const removeDevice = async (deviceId: string, rackLayoutId: string) => {
    await rackLayoutsService.placeDevice(deviceId, null, null, null)
    devices.value = devices.value.filter((d) => d.id !== deviceId)
  }

  return {
    rackLayouts,
    devices,
    loading,
    error,
    fetchByFacility,
    fetchDevices,
    uploadLayout,
    deleteLayout,
    placeDevice,
    removeDevice,
  }
}
