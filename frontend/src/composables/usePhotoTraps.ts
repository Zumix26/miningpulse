import { ref } from 'vue'
import { photoTrapsService } from '@/services/photo-traps.service'
import type { PhotoTrap, CreatePhotoTrapDto } from '@/types/photo-trap.types'

export function usePhotoTraps() {
  const photoTraps = ref<PhotoTrap[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchPhotoTraps = async () => {
    loading.value = true
    error.value = null
    try {
      photoTraps.value = await photoTrapsService.getAll()
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки фотоловушек'
    } finally {
      loading.value = false
    }
  }

  const createPhotoTrap = async (data: CreatePhotoTrapDto): Promise<PhotoTrap> => {
    loading.value = true
    error.value = null
    try {
      const created = await photoTrapsService.create(data)
      photoTraps.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания фотоловушки'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deletePhotoTrap = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await photoTrapsService.delete(id)
      photoTraps.value = photoTraps.value.filter((t) => t.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления фотоловушки'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { photoTraps, loading, error, fetchPhotoTraps, createPhotoTrap, deletePhotoTrap }
}