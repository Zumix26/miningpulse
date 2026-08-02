import { ref } from 'vue'
import { sitesService } from '@/services/sites.service'
import type { Site, CreateSiteDto, UpdateSiteDto } from '@/types/site.types'

export function useSites() {
  const sites = ref<Site[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchSites = async (customerId?: string) => {
    loading.value = true
    error.value = null
    try {
      sites.value = await sitesService.getAll(customerId)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки площадок'
    } finally {
      loading.value = false
    }
  }

  const createSite = async (data: CreateSiteDto) => {
    loading.value = true
    error.value = null
    try {
      const created = await sitesService.create(data)
      sites.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания площадки'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateSite = async (id: string, data: UpdateSiteDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await sitesService.update(id, data)
      const index = sites.value.findIndex((s) => s.id === id)
      if (index !== -1) sites.value[index] = updated
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления площадки'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteSite = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await sitesService.delete(id)
      sites.value = sites.value.filter((s) => s.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления площадки'
      throw e
    } finally {
      loading.value = false
    }
  }

  return {
    sites,
    loading,
    error,
    fetchSites,
    createSite,
    updateSite,
    deleteSite,
  }
}
