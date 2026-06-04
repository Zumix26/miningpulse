<template>
  <admin-layout>
    <div v-if="loading" class="py-12 text-center text-gray-500 dark:text-gray-400">Загрузка...</div>

    <div v-else-if="customer" class="space-y-6">

      <!-- Header -->
      <div>
        <button @click="$router.back()" class="mb-2 flex items-center text-sm text-brand-500 hover:text-brand-600">
          ← Назад к списку
        </button>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ customer.name }}</h1>
          <div class="flex gap-2">
            <button @click="showEditModal = true" class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600">
              Редактировать
            </button>
            <button @click="handleDelete" class="rounded-lg bg-error-500 px-4 py-2 text-sm text-white hover:bg-error-600">
              Удалить
            </button>
          </div>
        </div>
      </div>

      <!-- Customer info -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Информация о клиенте</h3>
        <div class="space-y-3">
          <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
            <a :href="`mailto:${customer.email}`" class="text-brand-500 hover:text-brand-600">{{ customer.email }}</a>
          </div>
          <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Статус</p>
            <span :class="customer.status === 'active' ? 'text-success-600' : 'text-gray-500'">
              {{ CUSTOMER_STATUS_LABELS[customer.status] }}
            </span>
          </div>
        </div>
      </div>

      <!-- Branches -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
            Филиалы ({{ branches.length }})
          </h3>
          <button
            @click="showAddBranch = !showAddBranch"
            class="rounded-lg bg-brand-500 px-3 py-1.5 text-sm text-white hover:bg-brand-600"
          >
            + Добавить филиал
          </button>
        </div>

        <!-- Add branch form -->
        <div v-if="showAddBranch" class="mb-4 flex items-end gap-3 rounded-lg border border-brand-200 bg-brand-50 p-4 dark:border-brand-800 dark:bg-brand-900/20">
          <div class="flex-1">
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Название филиала *</label>
            <input
              v-model="newBranchName"
              placeholder="Например: Центральный офис"
              class="h-9 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              @keyup.enter="handleAddBranch"
            />
          </div>
          <button
            @click="handleAddBranch"
            :disabled="!newBranchName.trim() || addingBranch"
            class="h-9 rounded-lg bg-brand-500 px-4 text-sm text-white disabled:opacity-50 hover:bg-brand-600"
          >
            {{ addingBranch ? '...' : 'Создать' }}
          </button>
          <button @click="showAddBranch = false; newBranchName = ''" class="h-9 rounded-lg border border-gray-300 px-3 text-sm text-gray-600 hover:bg-gray-50 dark:border-gray-600">
            Отмена
          </button>
        </div>

        <div v-if="branchesLoading" class="py-4 text-center text-gray-500">Загрузка...</div>
        <div v-else-if="branches.length === 0" class="py-4 text-center text-gray-500 dark:text-gray-400">
          Нет филиалов. Добавьте первый филиал.
        </div>
        <div v-else class="space-y-3">
          <div
            v-for="branch in branches"
            :key="branch.id"
            class="rounded-lg border border-gray-200 p-4 dark:border-gray-700"
          >
            <!-- Branch header -->
            <div class="mb-3 flex items-center justify-between">
              <p class="font-medium text-gray-800 dark:text-white">{{ branch.name }}</p>
              <div class="flex items-center gap-2">
                <button
                  @click="toggleAddBuilding(branch.id)"
                  class="rounded-lg border border-gray-300 px-2.5 py-1 text-xs text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400"
                >
                  + Здание
                </button>
                <button
                  @click="handleDeleteBranch(branch.id, branch.name)"
                  class="text-xs text-error-400 hover:text-error-600"
                >
                  Удалить
                </button>
              </div>
            </div>

            <!-- Add building form for this branch -->
            <div v-if="addBuildingForBranch === branch.id" class="mb-3 flex flex-wrap items-end gap-2 rounded-lg border border-dashed border-gray-300 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-800">
              <div class="flex-1 min-w-32">
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Название *</label>
                <input
                  v-model="newBuilding.name"
                  placeholder="Название здания"
                  class="h-8 w-full rounded border border-gray-300 px-2 text-xs dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>
              <div class="flex-1 min-w-40">
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Адрес *</label>
                <input
                  v-model="newBuilding.address"
                  placeholder="Адрес здания"
                  class="h-8 w-full rounded border border-gray-300 px-2 text-xs dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>
              <button
                @click="handleAddBuilding(branch.id)"
                :disabled="!newBuilding.name.trim() || !newBuilding.address.trim() || addingBuilding"
                class="h-8 rounded bg-brand-500 px-3 text-xs text-white disabled:opacity-50 hover:bg-brand-600"
              >
                {{ addingBuilding ? '...' : 'Добавить' }}
              </button>
              <button @click="addBuildingForBranch = null; newBuilding = { name: '', address: '' }" class="h-8 rounded border border-gray-300 px-2 text-xs text-gray-600">
                Отмена
              </button>
            </div>

            <!-- Buildings list -->
            <div v-if="getBuildingsForBranch(branch.id).length === 0" class="text-sm text-gray-400">
              Нет зданий
            </div>
            <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
              <div
                v-for="building in getBuildingsForBranch(branch.id)"
                :key="building.id"
                class="group relative flex flex-col rounded-xl border border-gray-200 bg-gray-50 transition hover:shadow-md dark:border-gray-600 dark:bg-gray-700"
              >
                <div class="flex items-start justify-between p-4">
                  <div class="min-w-0 flex-1">
                    <router-link
                      :to="{ name: 'BuildingDetail', params: { id: building.id } }"
                      class="block truncate font-semibold text-gray-800 hover:text-brand-500 dark:text-white dark:hover:text-brand-400"
                    >
                      {{ building.name }}
                    </router-link>
                    <p class="mt-0.5 truncate text-xs text-gray-400">{{ building.address }}</p>
                  </div>
                  <button
                    @click="handleDeleteBuilding(building.id, building.name)"
                    class="ml-2 hidden rounded p-1 text-gray-300 hover:text-error-500 group-hover:block"
                  >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>

                <div class="grid grid-cols-3 divide-x divide-gray-200 border-t border-gray-200 dark:divide-gray-600 dark:border-gray-600">
                  <div class="flex flex-col items-center py-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-white">{{ building.stats?.mouse_traps ?? 0 }}</span>
                    <span class="text-xs text-gray-400">Мышеловки</span>
                  </div>
                  <div class="flex flex-col items-center py-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-white">{{ building.stats?.photo_traps ?? 0 }}</span>
                    <span class="text-xs text-gray-400">Фото</span>
                  </div>
                  <div class="flex flex-col items-center py-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-white">{{ building.stats?.gateways ?? 0 }}</span>
                    <span class="text-xs text-gray-400">Шлюзы</span>
                  </div>
                </div>

                <div class="flex flex-wrap gap-1.5 border-t border-gray-200 p-3 dark:border-gray-600">
                  <span v-if="(building.stats?.total_catches ?? 0) > 0"
                    class="flex items-center gap-1 rounded-full bg-error-50 px-2 py-0.5 text-xs font-medium text-error-600 dark:bg-error-900/30 dark:text-error-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-error-500"></span>
                    {{ building.stats!.total_catches }} срабат.
                  </span>
                  <span v-if="(building.stats?.offline_count ?? 0) > 0"
                    class="flex items-center gap-1 rounded-full bg-warning-50 px-2 py-0.5 text-xs font-medium text-warning-600 dark:bg-warning-900/30 dark:text-warning-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-warning-500"></span>
                    {{ building.stats!.offline_count }} обслуж.
                  </span>
                  <span v-if="(building.stats?.total_catches ?? 0) === 0 && (building.stats?.offline_count ?? 0) === 0"
                    class="flex items-center gap-1 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-900/30 dark:text-success-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                    OK
                  </span>
                  <router-link
                    :to="{ name: 'BuildingDetail', params: { id: building.id } }"
                    class="ml-auto text-xs text-brand-500 hover:text-brand-600"
                  >Планы →</router-link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <customer-form-modal
      :is-open="showEditModal"
      :customer="customer ?? undefined"
      @close="showEditModal = false"
      @success="fetchCustomerDetails"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import CustomerFormModal from '@/components/pestcontrol/forms/CustomerFormModal.vue'
import { customersService } from '@/services/customers.service'
import { useCustomers } from '@/composables/useCustomers'
import { useBranches } from '@/composables/useBranches'
import { useBuildings } from '@/composables/useBuildings'
import type { Customer } from '@/types/customer.types'
import type { Building } from '@/types/building.types'
import { CUSTOMER_STATUS_LABELS } from '@/constants/labels'

const route = useRoute()
const router = useRouter()
const { deleteCustomer } = useCustomers()
const { branches, loading: branchesLoading, fetchBranches, createBranch, deleteBranch } = useBranches()
const { buildings, fetchBuildings, createBuilding, deleteBuilding } = useBuildings()

const customer = ref<Customer | null>(null)
const loading = ref(false)
const showEditModal = ref(false)

const showAddBranch = ref(false)
const newBranchName = ref('')
const addingBranch = ref(false)

const addBuildingForBranch = ref<string | null>(null)
const newBuilding = ref({ name: '', address: '' })
const addingBuilding = ref(false)

const getBuildingsForBranch = (branchId: string): Building[] =>
  buildings.value.filter((b) => b.branch_id === branchId)

const toggleAddBuilding = (branchId: string) => {
  addBuildingForBranch.value = addBuildingForBranch.value === branchId ? null : branchId
  newBuilding.value = { name: '', address: '' }
}

const fetchCustomerDetails = async () => {
  loading.value = true
  try {
    const id = route.params.id as string
    customer.value = await customersService.getById(id)
    await fetchBranches(id)
    await fetchBuildings()
  } catch {
    alert('Ошибка при загрузке информации о клиенте')
  } finally {
    loading.value = false
  }
}

const handleAddBranch = async () => {
  if (!newBranchName.value.trim() || !customer.value) return
  addingBranch.value = true
  try {
    await createBranch({ customer_id: customer.value.id, name: newBranchName.value.trim() })
    newBranchName.value = ''
    showAddBranch.value = false
  } finally {
    addingBranch.value = false
  }
}

const handleDeleteBranch = async (id: string, name: string) => {
  if (!confirm(`Удалить филиал "${name}"? Все здания в нём тоже будут удалены.`)) return
  await deleteBranch(id)
  await fetchBuildings()
}

const handleAddBuilding = async (branchId: string) => {
  if (!newBuilding.value.name.trim() || !newBuilding.value.address.trim()) return
  addingBuilding.value = true
  try {
    await createBuilding({ branch_id: branchId, name: newBuilding.value.name.trim(), address: newBuilding.value.address.trim() })
    newBuilding.value = { name: '', address: '' }
    addBuildingForBranch.value = null
  } finally {
    addingBuilding.value = false
  }
}

const handleDeleteBuilding = async (id: string, name: string) => {
  if (!confirm(`Удалить здание "${name}"?`)) return
  await deleteBuilding(id)
}

const handleDelete = async () => {
  if (!customer.value) return
  if (confirm(`Удалить клиента "${customer.value.name}"?`)) {
    try {
      await deleteCustomer(customer.value.id)
      router.push('/customers')
    } catch {
      alert('Ошибка при удалении клиента')
    }
  }
}

onMounted(fetchCustomerDetails)
</script>