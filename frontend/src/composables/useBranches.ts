import { ref } from 'vue'
import { branchesService } from '@/services/branches.service'
import type { Branch, CreateBranchDto, UpdateBranchDto } from '@/types/branch.types'

export function useBranches() {
  const branches = ref<Branch[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchBranches = async (customerId?: string) => {
    loading.value = true
    error.value = null
    try {
      branches.value = await branchesService.getAll(customerId)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки филиалов'
    } finally {
      loading.value = false
    }
  }

  const createBranch = async (data: CreateBranchDto) => {
    loading.value = true
    error.value = null
    try {
      const created = await branchesService.create(data)
      branches.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания филиала'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateBranch = async (id: string, data: UpdateBranchDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await branchesService.update(id, data)
      const index = branches.value.findIndex((b) => b.id === id)
      if (index !== -1) branches.value[index] = updated
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления филиала'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteBranch = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await branchesService.delete(id)
      branches.value = branches.value.filter((b) => b.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления филиала'
      throw e
    } finally {
      loading.value = false
    }
  }

  return {
    branches,
    loading,
    error,
    fetchBranches,
    createBranch,
    updateBranch,
    deleteBranch,
  }
}