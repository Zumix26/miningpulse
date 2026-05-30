<template>
  <admin-layout>
    <div class="space-y-4">
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Здания</h1>
        <button
          @click="showCreateModal = true"
          class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600"
        >
          + Добавить здание
        </button>
      </div>

      <div v-if="loading" class="py-12 text-center text-gray-500">Загрузка...</div>
      <div v-else-if="error" class="rounded-lg bg-error-50 p-4 text-error-700">{{ error }}</div>
      <div v-else-if="buildings.length === 0" class="rounded-lg bg-white p-12 text-center shadow-sm dark:bg-gray-800">
        <p class="text-gray-500 dark:text-gray-400">Нет зданий. Сначала создайте филиал, затем добавьте здание к нему.</p>
      </div>

      <div v-else class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
        <div class="overflow-x-auto">
          <table class="w-full table-auto">
            <thead>
              <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-700">
                <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Название</th>
                <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Адрес</th>
                <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Филиал</th>
                <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Действия</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="building in buildings"
                :key="building.id"
                class="border-b border-gray-200 last:border-0 dark:border-gray-700"
              >
                <td class="px-6 py-4 font-medium text-gray-800 dark:text-white">{{ building.name }}</td>
                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ building.address }}</td>
                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                  {{ getBranchName(building.branch_id) }}
                </td>
                <td class="px-6 py-4">
                  <button @click="handleDelete(building.id)" class="text-sm text-error-500 hover:text-error-600">
                    Удалить
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Create Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Новое здание</h2>
        <form @submit.prevent="handleCreate" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Филиал *</label>
            <select v-model="form.branch_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
              <option value="" disabled>Выберите филиал</option>
              <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
            </select>
            <p v-if="branches.length === 0" class="mt-1 text-xs text-gray-400">Нет доступных филиалов. Сначала создайте филиал.</p>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Название *</label>
            <input v-model="form.name" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Адрес *</label>
            <input v-model="form.address" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
          </div>
          <div class="flex gap-3 pt-2">
            <button type="submit" :disabled="!form.branch_id" class="flex-1 rounded-lg bg-brand-500 py-2 text-sm text-white hover:bg-brand-600 disabled:opacity-50">Создать</button>
            <button type="button" @click="showCreateModal = false" class="flex-1 rounded-lg border border-gray-300 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">Отмена</button>
          </div>
        </form>
      </div>
    </div>
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import { useBuildings } from '@/composables/useBuildings'
import { useBranches } from '@/composables/useBranches'
import type { CreateBuildingDto } from '@/types/building.types'

const { buildings, loading, error, fetchBuildings, createBuilding, deleteBuilding } = useBuildings()
const { branches, fetchBranches } = useBranches()

const showCreateModal = ref(false)
const form = ref<CreateBuildingDto>({ branch_id: '', name: '', address: '' })

const getBranchName = (branchId: string) =>
  branches.value.find((b) => b.id === branchId)?.name ?? branchId

const handleCreate = async () => {
  await createBuilding(form.value)
  form.value = { branch_id: '', name: '', address: '' }
  showCreateModal.value = false
}

const handleDelete = async (id: string) => {
  if (confirm('Удалить здание?')) await deleteBuilding(id)
}

onMounted(() => {
  fetchBuildings()
  fetchBranches()
})
</script>
