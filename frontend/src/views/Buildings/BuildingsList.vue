<template>
  <admin-layout>
    <div class="space-y-6">

      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Объекты</h1>
        <button
          @click="showCreateModal = true"
          class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600"
        >
          + Добавить здание
        </button>
      </div>

      <div v-if="loading" class="py-16 text-center text-gray-400">Загрузка...</div>
      <div v-else-if="error" class="rounded-lg bg-error-50 p-4 text-error-700">{{ error }}</div>
      <div v-else-if="buildings.length === 0" class="rounded-lg bg-white p-12 text-center shadow-sm dark:bg-gray-800">
        <p class="text-gray-500">Нет зданий.</p>
      </div>

      <!-- Группировка по филиалам -->
      <div v-else class="space-y-8">
        <div v-for="branch in groupedByBranch" :key="branch.id">

          <!-- Заголовок филиала -->
          <div class="mb-3 flex items-center gap-3">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-100 dark:bg-brand-900/30">
              <svg class="h-4 w-4 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-semibold text-gray-800 dark:text-white">{{ branch.name }}</h2>
              <p class="text-xs text-gray-400">{{ branch.buildings.length }} {{ plural(branch.buildings.length, 'здание', 'здания', 'зданий') }}</p>
            </div>
          </div>

          <!-- Карточки зданий -->
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div
              v-for="building in branch.buildings"
              :key="building.id"
              class="group relative flex flex-col rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
            >
              <!-- Верхняя часть -->
              <div class="flex items-start justify-between p-5">
                <div class="flex-1 min-w-0">
                  <router-link
                    :to="{ name: 'BuildingDetail', params: { id: building.id } }"
                    class="block truncate text-base font-semibold text-gray-800 hover:text-brand-500 dark:text-white dark:hover:text-brand-400"
                  >
                    {{ building.name }}
                  </router-link>
                  <p class="mt-1 truncate text-sm text-gray-400">{{ building.address }}</p>
                </div>
                <button
                  @click="handleDelete(building.id)"
                  class="ml-2 hidden rounded p-1 text-gray-300 hover:text-error-500 group-hover:block dark:text-gray-600"
                  title="Удалить"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </div>

              <!-- Статистика -->
              <div class="grid grid-cols-3 divide-x divide-gray-100 border-t border-gray-100 dark:divide-gray-700 dark:border-gray-700">
                <div class="flex flex-col items-center py-3">
                  <span class="text-lg font-bold text-gray-800 dark:text-white">{{ building.stats?.mouse_traps ?? 0 }}</span>
                  <span class="text-xs text-gray-400">Мышеловки</span>
                </div>
                <div class="flex flex-col items-center py-3">
                  <span class="text-lg font-bold text-gray-800 dark:text-white">{{ building.stats?.photo_traps ?? 0 }}</span>
                  <span class="text-xs text-gray-400">Фотоловушки</span>
                </div>
                <div class="flex flex-col items-center py-3">
                  <span class="text-lg font-bold text-gray-800 dark:text-white">{{ building.stats?.gateways ?? 0 }}</span>
                  <span class="text-xs text-gray-400">Шлюзы</span>
                </div>
              </div>

              <!-- Алерты -->
              <div class="flex gap-2 border-t border-gray-100 p-4 dark:border-gray-700">
                <div
                  v-if="(building.stats?.total_catches ?? 0) > 0"
                  class="flex items-center gap-1.5 rounded-full bg-error-50 px-3 py-1 text-xs font-medium text-error-600 dark:bg-error-900/30 dark:text-error-400"
                >
                  <span class="h-1.5 w-1.5 rounded-full bg-error-500"></span>
                  {{ building.stats!.total_catches }} срабатываний
                </div>
                <div
                  v-if="(building.stats?.offline_count ?? 0) > 0"
                  class="flex items-center gap-1.5 rounded-full bg-warning-50 px-3 py-1 text-xs font-medium text-warning-600 dark:bg-warning-900/30 dark:text-warning-400"
                >
                  <span class="h-1.5 w-1.5 rounded-full bg-warning-500"></span>
                  {{ building.stats!.offline_count }} требуют обслуживания
                </div>
                <div
                  v-if="(building.stats?.total_catches ?? 0) === 0 && (building.stats?.offline_count ?? 0) === 0"
                  class="flex items-center gap-1.5 rounded-full bg-success-50 px-3 py-1 text-xs font-medium text-success-600 dark:bg-success-900/30 dark:text-success-400"
                >
                  <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                  Всё в порядке
                </div>

                <router-link
                  :to="{ name: 'BuildingDetail', params: { id: building.id } }"
                  class="ml-auto text-xs text-brand-500 hover:text-brand-600"
                >
                  Планы →
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Модал создания -->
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
import { ref, computed, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import { useBuildings } from '@/composables/useBuildings'
import { useBranches } from '@/composables/useBranches'
import type { CreateBuildingDto } from '@/types/building.types'

const { buildings, loading, error, fetchBuildings, createBuilding, deleteBuilding } = useBuildings()
const { branches, fetchBranches } = useBranches()

const showCreateModal = ref(false)
const form = ref<CreateBuildingDto>({ branch_id: '', name: '', address: '' })

const groupedByBranch = computed(() => {
  return branches.value
    .map((branch) => ({
      ...branch,
      buildings: buildings.value.filter((b) => b.branch_id === branch.id),
    }))
    .filter((branch) => branch.buildings.length > 0)
})

const plural = (n: number, one: string, few: string, many: string) => {
  const mod10 = n % 10
  const mod100 = n % 100
  if (mod10 === 1 && mod100 !== 11) return one
  if (mod10 >= 2 && mod10 <= 4 && (mod100 < 10 || mod100 >= 20)) return few
  return many
}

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
