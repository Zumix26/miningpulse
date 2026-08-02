import apiClient from './api'
import type { RackLayout, RackLayoutDevice } from '@/types/rack-layout.types'

export const rackLayoutsService = {
  async getByFacility(facilityId: string): Promise<RackLayout[]> {
    const res = await apiClient.get<RackLayout[]>(`/v1/facilities/${facilityId}/rack-layouts`)
    return res.data
  },

  async upload(facilityId: string, name: string, image: File): Promise<RackLayout> {
    const form = new FormData()
    form.append('name', name)
    form.append('image', image)
    const res = await apiClient.post<RackLayout>(
      `/v1/facilities/${facilityId}/rack-layouts`,
      form,
      { headers: { 'Content-Type': 'multipart/form-data' } },
    )
    return res.data
  },

  async delete(id: string): Promise<void> {
    await apiClient.delete(`/v1/rack-layouts/${id}`)
  },

  async getDevices(rackLayoutId: string): Promise<RackLayoutDevice[]> {
    const res = await apiClient.get<RackLayoutDevice[]>(`/v1/rack-layouts/${rackLayoutId}/devices`)
    return res.data
  },

  async placeDevice(
    deviceId: string,
    rackLayoutId: string | null,
    x: number | null,
    y: number | null,
  ): Promise<void> {
    await apiClient.patch(`/v1/devices/${deviceId}/placement`, {
      rack_layout_id: rackLayoutId,
      x_coord: x,
      y_coord: y,
    })
  },
}
