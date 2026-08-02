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

      <!-- Sites -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
            Площадки ({{ sites.length }})
          </h3>
          <button
            @click="showAddSite = !showAddSite"
            class="rounded-lg bg-brand-500 px-3 py-1.5 text-sm text-white hover:bg-brand-600"
          >
            + Добавить площадку
          </button>
        </div>

        <!-- Add site form -->
        <div v-if="showAddSite" class="mb-4 flex items-end gap-3 rounded-lg border border-brand-200 bg-brand-50 p-4 dark:border-brand-800 dark:bg-brand-900/20">
          <div class="flex-1">
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Название площадки *</label>
            <input
              v-model="newSiteName"
              placeholder="Например: Основная площадка"
              class="h-9 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              @keyup.enter="handleAddSite"
            />
          </div>
          <button
            @click="handleAddSite"
            :disabled="!newSiteName.trim() || addingSite"
            class="h-9 rounded-lg bg-brand-500 px-4 text-sm text-white disabled:opacity-50 hover:bg-brand-600"
          >
            {{ addingSite ? '...' : 'Создать' }}
          </button>
          <button @click="showAddSite = false; newSiteName = ''" class="h-9 rounded-lg border border-gray-300 px-3 text-sm text-gray-600 hover:bg-gray-50 dark:border-gray-600">
            Отмена
          </button>
        </div>

        <div v-if="sitesLoading" class="py-4 text-center text-gray-500">Загрузка...</div>
        <div v-else-if="sites.length === 0" class="py-4 text-center text-gray-500 dark:text-gray-400">
          Нет площадок. Добавьте первую площадку.
        </div>
        <div v-else class="space-y-3">
          <div
            v-for="site in sites"
            :key="site.id"
            class="rounded-lg border border-gray-200 p-4 dark:border-gray-700"
          >
            <!-- Site header -->
            <div class="mb-3 flex items-center justify-between">
              <p class="font-medium text-gray-800 dark:text-white">{{ site.name }}</p>
              <div class="flex items-center gap-2">
                <button
                  @click="toggleAddFacility(site.id)"
                  class="rounded-lg border border-gray-300 px-2.5 py-1 text-xs text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400"
                >
                  + Объект
                </button>
                <button
                  @click="handleDeleteSite(site.id, site.name)"
                  class="text-xs text-error-400 hover:text-error-600"
                >
                  Удалить
                </button>
              </div>
            </div>

            <!-- Add facility form for this site -->
            <div v-if="addFacilityForSite === site.id" class="mb-3 flex flex-wrap items-end gap-2 rounded-lg border border-dashed border-gray-300 bg-gray-50 p-3 dark:border-gray-600 dark:bg-gray-800">
              <div class="flex-1 min-w-32">
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Название *</label>
                <input
                  v-model="newFacility.name"
                  placeholder="Название объекта"
                  class="h-8 w-full rounded border border-gray-300 px-2 text-xs dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>
              <div class="flex-1 min-w-40">
                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Адрес *</label>
                <input
                  v-model="newFacility.address"
                  placeholder="Адрес объекта"
                  class="h-8 w-full rounded border border-gray-300 px-2 text-xs dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
              </div>
              <button
                @click="handleAddFacility(site.id)"
                :disabled="!newFacility.name.trim() || !newFacility.address.trim() || addingFacility"
                class="h-8 rounded bg-brand-500 px-3 text-xs text-white disabled:opacity-50 hover:bg-brand-600"
              >
                {{ addingFacility ? '...' : 'Добавить' }}
              </button>
              <button @click="addFacilityForSite = null; newFacility = { name: '', address: '' }" class="h-8 rounded border border-gray-300 px-2 text-xs text-gray-600">
                Отмена
              </button>
            </div>

            <!-- Facilities list -->
            <div v-if="getFacilitiesForSite(site.id).length === 0" class="text-sm text-gray-400">
              Нет объектов
            </div>
            <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
              <div
                v-for="facility in getFacilitiesForSite(site.id)"
                :key="facility.id"
                class="group relative flex flex-col rounded-xl border border-gray-200 bg-gray-50 transition hover:shadow-md dark:border-gray-600 dark:bg-gray-700"
              >
                <div class="flex items-start justify-between p-4">
                  <div class="min-w-0 flex-1">
                    <router-link
                      :to="{ name: 'FacilityDetail', params: { id: facility.id } }"
                      class="block truncate font-semibold text-gray-800 hover:text-brand-500 dark:text-white dark:hover:text-brand-400"
                    >
                      {{ facility.name }}
                    </router-link>
                    <p class="mt-0.5 truncate text-xs text-gray-400">{{ facility.address }}</p>
                  </div>
                  <button
                    @click="handleDeleteFacility(facility.id, facility.name)"
                    class="ml-2 hidden rounded p-1 text-gray-300 hover:text-error-500 group-hover:block"
                  >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                  </button>
                </div>

                <div class="grid grid-cols-3 divide-x divide-gray-200 border-t border-gray-200 dark:divide-gray-600 dark:border-gray-600">
                  <div class="flex flex-col items-center py-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-white">{{ facility.stats?.rack_sensor_nodes ?? 0 }}</span>
                    <span class="text-xs text-gray-400">Датчики</span>
                  </div>
                  <div class="flex flex-col items-center py-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-white">{{ facility.stats?.vision_nodes ?? 0 }}</span>
                    <span class="text-xs text-gray-400">Видео</span>
                  </div>
                  <div class="flex flex-col items-center py-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-white">{{ facility.stats?.gateways ?? 0 }}</span>
                    <span class="text-xs text-gray-400">Шлюзы</span>
                  </div>
                </div>

                <div class="flex flex-wrap gap-1.5 border-t border-gray-200 p-3 dark:border-gray-600">
                  <span v-if="(facility.stats?.total_incidents ?? 0) > 0"
                    class="flex items-center gap-1 rounded-full bg-error-50 px-2 py-0.5 text-xs font-medium text-error-600 dark:bg-error-900/30 dark:text-error-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-error-500"></span>
                    {{ facility.stats!.total_incidents }} инцид.
                  </span>
                  <span v-if="(facility.stats?.offline_count ?? 0) > 0"
                    class="flex items-center gap-1 rounded-full bg-warning-50 px-2 py-0.5 text-xs font-medium text-warning-600 dark:bg-warning-900/30 dark:text-warning-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-warning-500"></span>
                    {{ facility.stats!.offline_count }} обслуж.
                  </span>
                  <span v-if="(facility.stats?.total_incidents ?? 0) === 0 && (facility.stats?.offline_count ?? 0) === 0"
                    class="flex items-center gap-1 rounded-full bg-success-50 px-2 py-0.5 text-xs font-medium text-success-600 dark:bg-success-900/30 dark:text-success-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-success-500"></span>
                    OK
                  </span>
                  <router-link
                    :to="{ name: 'FacilityDetail', params: { id: facility.id } }"
                    class="ml-auto text-xs text-brand-500 hover:text-brand-600"
                  >Планировки →</router-link>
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
import CustomerFormModal from '@/components/miningfarm/forms/CustomerFormModal.vue'
import { customersService } from '@/services/customers.service'
import { useCustomers } from '@/composables/useCustomers'
import { useSites } from '@/composables/useSites'
import { useFacilities } from '@/composables/useFacilities'
import type { Customer } from '@/types/customer.types'
import type { Facility } from '@/types/facility.types'
import { CUSTOMER_STATUS_LABELS } from '@/constants/labels'

const route = useRoute()
const router = useRouter()
const { deleteCustomer } = useCustomers()
const { sites, loading: sitesLoading, fetchSites, createSite, deleteSite } = useSites()
const { facilities, fetchFacilities, createFacility, deleteFacility } = useFacilities()

const customer = ref<Customer | null>(null)
const loading = ref(false)
const showEditModal = ref(false)

const showAddSite = ref(false)
const newSiteName = ref('')
const addingSite = ref(false)

const addFacilityForSite = ref<string | null>(null)
const newFacility = ref({ name: '', address: '' })
const addingFacility = ref(false)

const getFacilitiesForSite = (siteId: string): Facility[] =>
  facilities.value.filter((f) => f.site_id === siteId)

const toggleAddFacility = (siteId: string) => {
  addFacilityForSite.value = addFacilityForSite.value === siteId ? null : siteId
  newFacility.value = { name: '', address: '' }
}

const fetchCustomerDetails = async () => {
  loading.value = true
  try {
    const id = route.params.id as string
    customer.value = await customersService.getById(id)
    await fetchSites(id)
    await fetchFacilities()
  } catch {
    alert('Ошибка при загрузке информации о клиенте')
  } finally {
    loading.value = false
  }
}

const handleAddSite = async () => {
  if (!newSiteName.value.trim() || !customer.value) return
  addingSite.value = true
  try {
    await createSite({ customer_id: customer.value.id, name: newSiteName.value.trim() })
    newSiteName.value = ''
    showAddSite.value = false
  } finally {
    addingSite.value = false
  }
}

const handleDeleteSite = async (id: string, name: string) => {
  if (!confirm(`Удалить площадку "${name}"? Все объекты на ней тоже будут удалены.`)) return
  await deleteSite(id)
  await fetchFacilities()
}

const handleAddFacility = async (siteId: string) => {
  if (!newFacility.value.name.trim() || !newFacility.value.address.trim()) return
  addingFacility.value = true
  try {
    await createFacility({ site_id: siteId, name: newFacility.value.name.trim(), address: newFacility.value.address.trim() })
    newFacility.value = { name: '', address: '' }
    addFacilityForSite.value = null
  } finally {
    addingFacility.value = false
  }
}

const handleDeleteFacility = async (id: string, name: string) => {
  if (!confirm(`Удалить объект "${name}"?`)) return
  await deleteFacility(id)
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
