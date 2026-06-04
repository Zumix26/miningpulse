import apiClient from './api'
import type { FloorPlan, FloorPlanDevice } from '@/types/floor-plan.types'

export const floorPlansService = {
  async getByBuilding(buildingId: string): Promise<FloorPlan[]> {
    const res = await apiClient.get<FloorPlan[]>(`/v1/buildings/${buildingId}/floor-plans`)
    return res.data
  },

  async upload(buildingId: string, name: string, image: File): Promise<FloorPlan> {
    const form = new FormData()
    form.append('name', name)
    form.append('image', image)
    const res = await apiClient.post<FloorPlan>(`/v1/buildings/${buildingId}/floor-plans`, form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    return res.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/floor-plans/${id}`)
  },

  async getDevices(floorPlanId: string): Promise<FloorPlanDevice[]> {
    const res = await apiClient.get<FloorPlanDevice[]>(`/v1/floor-plans/${floorPlanId}/devices`)
    return res.data
  },

  async placeDevice(deviceId: string, floorPlanId: string | null, x: number | null, y: number | null): Promise<void> {
    await apiClient.patch(`/v1/devices/${deviceId}/placement`, {
      floor_plan_id: floorPlanId,
      x_coord: x,
      y_coord: y,
    })
  },
}