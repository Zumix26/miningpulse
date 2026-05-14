<template>
  <admin-layout>
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="text-gray-600 dark:text-gray-400">Загрузка...</div>
    </div>

    <div v-else-if="facility" class="space-y-6">
      <!-- Header -->
      <div>
        <button
          @click="$router.back()"
          class="mb-2 flex items-center text-sm text-brand-500 hover:text-brand-600"
        >
          <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 19l-7-7 7-7"
            />
          </svg>
          Назад к списку
        </button>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white sm:text-3xl">
            {{ facility?.name ?? 'Загрузка...' }}
          </h1>
          <div class="flex gap-2">
            <button
              @click="handleEdit"
              class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600 sm:flex-none"
            >
              <span class="hidden sm:inline">Редактировать</span>
              <svg class="h-5 w-5 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
            </button>
            <button
              @click="handleDelete"
              class="flex-1 rounded-lg bg-error-500 px-4 py-2 text-sm text-white hover:bg-error-600 sm:flex-none"
            >
              <span class="hidden sm:inline">Удалить</span>
              <svg class="h-5 w-5 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <Tabs v-model="activeTab" :tabs="tabs">
        <!-- Overview Tab -->
        <facility-overview-tab
          v-if="activeTab === 'overview'"
          :facility="facility"
          :gateway-count="facility.gateway_count ?? 0"
          :total-traps="0"
          :active-traps="0"
          :total-events="0"
        />

        <!-- Gateways Tab -->
        <div v-if="activeTab === 'gateways'">
          <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Шлюзы</h3>
            <button
              @click="handleAddGateway"
              class="rounded-lg bg-brand-500 px-4 py-2 text-center text-sm text-white hover:bg-brand-600"
            >
              Добавить шлюз
            </button>
          </div>
          <div
            v-if="(facility?.gateway_count ?? 0) === 0"
            class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800"
          >
            <div class="py-8 text-center text-gray-600 dark:text-gray-400">
              Нет подключенных шлюзов
            </div>
          </div>
          <div v-else class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
            <div class="max-w-full overflow-x-auto">
              <table class="w-full table-auto">
                <thead>
                  <tr
                    class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-700"
                  >
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Название</th>
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">
                      Последняя активность
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="gateway in (facility?.gateways ?? [])"
                    :key="gateway.id"
                    class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
                  >
                    <td class="px-6 py-5">
                      <router-link
                        :to="`/gateways/${gateway.id}`"
                        class="font-medium text-brand-500 hover:text-brand-600"
                      >
                        {{ gateway.name }}
                      </router-link>
                      <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ gateway.hardware_id }}
                      </p>
                    </td>
                    <td class="px-6 py-5">
                      <span
                        class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
                        :class="getGatewayStatusClass(gateway.status ?? 'unknown')"
                      >
                        <span
                          class="h-2 w-2 rounded-full"
                          :class="getGatewayStatusDotClass(gateway.status ?? 'unknown')"
                        ></span>
                        {{ GATEWAY_STATUS_LABELS[gateway.status ?? 'unknown'] || 'Загрузка...' }}
                      </span>
                    </td>
                    <td class="px-6 py-5">
                      <p class="text-gray-800 dark:text-white">
                        {{ gateway.last_seen_at ? formatRelativeTime(gateway.last_seen_at) : 'Нет данных' }}
                      </p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Traps Tab -->
        <facility-traps-tab
          v-if="activeTab === 'traps' && facility"
          :facility="facility"
          @trap-count-updated="updateTrapCount"
        />

        <!-- Analytics Tab -->
        <facility-analytics-tab v-if="activeTab === 'analytics'" />

        <!-- Documents Tab -->
        <facility-documents-tab v-if="activeTab === 'documents'" />

        <!-- Visits Tab -->
        <facility-visits-tab v-if="activeTab === 'visits'" />

        <!-- Logs Tab -->
        <facility-logs-tab v-if="activeTab === 'logs'" />
      </Tabs>
    </div>

    <facility-form-modal
      :is-open="showEditModal"
      :facility="facility|| undefined"
      @close="closeEditModal"
      @success="handleEditSuccess"
    />

    <gateway-form-modal
      :is-open="showGatewayModal"
      :facility-id="facility?.id"
      @close="closeGatewayModal"
      @success="handleGatewaySuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import Tabs, { type Tab } from '@/components/ui/Tabs.vue'
import FacilityFormModal from '@/components/pestcontrol/forms/FacilityFormModal.vue'
import GatewayFormModal from '@/components/pestcontrol/forms/GatewayFormModal.vue'
import FacilityOverviewTab from '@/components/facilities/FacilityOverviewTab.vue'
import FacilityTrapsTab from '@/components/facilities/FacilityTrapsTab.vue'
import FacilityAnalyticsTab from '@/components/facilities/FacilityAnalyticsTab.vue'
import FacilityDocumentsTab from '@/components/facilities/FacilityDocumentsTab.vue'
import FacilityVisitsTab from '@/components/facilities/FacilityVisitsTab.vue'
import FacilityLogsTab from '@/components/facilities/FacilityLogsTab.vue'
import { facilitiesService } from '@/services/facilities.service'
import { trapsService } from '@/services/traps.service'
import { useFacilities } from '@/composables/useFacilities'
import type { FacilityWithGateways } from '@/types/facility.types'
import { GATEWAY_STATUS_LABELS } from '@/constants/labels'
import { formatRelativeTime } from '@/utils/dateFormat'
import GridIcon from '@/icons/GridIcon.vue'
import PlugInIcon from '@/icons/PlugInIcon.vue'
import BoxCubeIcon from '@/icons/BoxCubeIcon.vue'
import PieChartIcon from '@/icons/PieChartIcon.vue'
import DocsIcon from '@/icons/DocsIcon.vue'
import CalenderIcon from '@/icons/CalenderIcon.vue'
import ListIcon from '@/icons/ListIcon.vue'

const route = useRoute()
const router = useRouter()
const { deleteFacility } = useFacilities()

const facility = ref<FacilityWithGateways | null>(null)
const loading = ref(false)
const showEditModal = ref(false)
const showGatewayModal = ref(false)
const activeTab = ref('overview')
const trapCount = ref(0)

const tabs = computed<Tab[]>(() => [
  {
    id: 'overview',
    label: 'Обзор',
    icon: GridIcon,
  },
  {
    id: 'gateways',
    label: 'Шлюзы',
    icon: PlugInIcon,
    badge: facility.value?.gateway_count || 0,
  },
  {
    id: 'traps',
    label: 'Ловушки',
    icon: BoxCubeIcon,
    badge: trapCount.value,
  },
  {
    id: 'analytics',
    label: 'Аналитика',
    icon: PieChartIcon,
  },
  {
    id: 'documents',
    label: 'Документы',
    icon: DocsIcon,
  },
  {
    id: 'visits',
    label: 'Визиты',
    icon: CalenderIcon,
  },
  {
    id: 'logs',
    label: 'Журнал',
    icon: ListIcon,
  },
])

const fetchFacilityDetails = async () => {
  loading.value = true
  try {
    const id = route.params.id as string
    facility.value = await facilitiesService.getById(id)
    await fetchTrapCount()
  } catch (error) {
    console.error('Error fetching facility details:', error)
    alert('Ошибка при загрузке информации об объекте')
  } finally {
    loading.value = false
  }
}

const fetchTrapCount = async () => {
  if (!facility.value || !facility.value.gateways) return

  try {
    const gatewayIds = facility.value.gateways.map(g => g.id)
    if (gatewayIds.length === 0) {
      trapCount.value = 0
      return
    }

    const allTraps = await trapsService.getAll()
    trapCount.value = allTraps.filter(trap => gatewayIds.includes(trap.gateway_id)).length
  } catch (error) {
    console.error('Error fetching trap count:', error)
    trapCount.value = 0
  }
}

const handleEdit = () => {
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
}

const handleEditSuccess = () => {
  fetchFacilityDetails()
}

const handleAddGateway = () => {
  showGatewayModal.value = true
}

const closeGatewayModal = () => {
  showGatewayModal.value = false
}

const handleGatewaySuccess = () => {
  fetchFacilityDetails()
}

const updateTrapCount = (count: number) => {
  trapCount.value = count
}

const handleDelete = async () => {
  if (!facility.value) return

  const facilityName = facility.value.name ?? 'этот объект'
  const facilityId = facility.value.id

  if (!facilityId) {
    alert('Ошибка: ID объекта не найден')
    return
  }

  if (confirm(`Вы уверены, что хотите удалить объект "${facilityName}"?`)) {
    try {
      await deleteFacility(facilityId)
      await router.push('/facilities')
      // eslint-disable-next-line @typescript-eslint/no-unused-vars
    } catch (error) {
      alert('Ошибка при удалении объекта')
    }
  }
}

const getGatewayStatusClass = (status: string) => {
  const classes = {
    online: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    offline: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    maintenance: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
  }
  return classes[status as keyof typeof classes] || classes.offline
}

const getGatewayStatusDotClass = (status: string) => {
  const classes = {
    online: 'bg-success-500',
    offline: 'bg-error-500',
    maintenance: 'bg-warning-500',
  }
  return classes[status as keyof typeof classes] || classes.offline
}

onMounted(() => {
  fetchFacilityDetails()
})
</script>
