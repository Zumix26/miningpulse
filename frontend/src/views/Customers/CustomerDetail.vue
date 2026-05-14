<template>
  <admin-layout>
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="text-gray-600 dark:text-gray-400">Загрузка...</div>
    </div>

    <div v-else-if="customer" class="space-y-6">
      <!-- Header -->
      <div>
        <button
          @click="$router.back()"
          class="mb-2 flex items-center text-sm text-brand-500 hover:text-brand-600"
        >
          <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Назад к списку
        </button>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white sm:text-3xl">
            {{ customer.customer.name }}
          </h1>
          <div class="flex gap-2">
            <button
              @click="handleEdit"
              class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600 sm:flex-none"
            >
              <span class="hidden sm:inline">Редактировать</span>
              <svg class="h-5 w-5 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click="handleDelete"
              class="flex-1 rounded-lg bg-error-500 px-4 py-2 text-sm text-white hover:bg-error-600 sm:flex-none"
            >
              <span class="hidden sm:inline">Удалить</span>
              <svg class="h-5 w-5 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <Tabs v-model="activeTab" :tabs="tabs">
        <!-- Overview Tab -->
        <customer-overview-tab
          v-if="activeTab === 'overview'"
          :customer="customer.customer"
          :facilities-count="customer.facilities_count"
          :active-facilities="activeFacilitiesCount"
          :total-gateways="totalGatewaysCount"
        />

        <!-- Facilities Tab -->
        <div v-if="activeTab === 'facilities'">
          <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Объекты</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
              Создайте объект и укажите этого клиента в форме создания
            </p>
          </div>
          <div v-if="customer.facilities_count === 0" class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
            <div class="py-8 text-center text-gray-600 dark:text-gray-400">
              Нет объектов у этого клиента
            </div>
          </div>
          <div v-else class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
            <div class="max-w-full overflow-x-auto">
              <table class="w-full table-auto">
                <thead>
                  <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-700">
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Название</th>
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Тип</th>
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Город</th>
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Площадь</th>
                    <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="facility in customer.facilities"
                    :key="facility.id"
                    class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
                  >
                    <td class="px-6 py-5">
                      <router-link
                        :to="`/facilities/${facility.id}`"
                        class="font-medium text-brand-500 hover:text-brand-600"
                      >
                        {{ facility.name }}
                      </router-link>
                    </td>
                    <td class="px-6 py-5">
                      <span
                        class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                        :class="getFacilityTypeClass(facility.type)"
                      >
                        {{ FACILITY_TYPE_LABELS[facility.type] }}
                      </span>
                    </td>
                    <td class="px-6 py-5">
                      <p class="text-gray-800 dark:text-white">{{ facility.address.city }}</p>
                    </td>
                    <td class="px-6 py-5">
                      <p class="text-gray-800 dark:text-white">{{ facility.area }} м²</p>
                    </td>
                    <td class="px-6 py-5">
                      <span
                        class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
                        :class="getFacilityStatusClass(facility.status)"
                      >
                        <span class="h-2 w-2 rounded-full" :class="getFacilityStatusDotClass(facility.status)"></span>
                        {{ FACILITY_STATUS_LABELS[facility.status] }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </Tabs>
    </div>

    <customer-form-modal
      :is-open="showEditModal"
      :customer="customer?.customer"
      @close="closeEditModal"
      @success="handleEditSuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import Tabs, { type Tab } from '@/components/ui/Tabs.vue'
import CustomerFormModal from '@/components/pestcontrol/forms/CustomerFormModal.vue'
import CustomerOverviewTab from '@/components/customers/CustomerOverviewTab.vue'
import { customersService } from '@/services/customers.service'
import { useCustomers } from '@/composables/useCustomers'
import type { CustomerWithFacilities } from '@/types/customer.types'
import { FACILITY_TYPE_LABELS, FACILITY_STATUS_LABELS } from '@/constants/labels'
import GridIcon from '@/icons/GridIcon.vue'
import PlugInIcon from '@/icons/PlugInIcon.vue'

const route = useRoute()
const router = useRouter()
const { deleteCustomer } = useCustomers()

const customer = ref<CustomerWithFacilities | null>(null)
const loading = ref(false)
const showEditModal = ref(false)
const activeTab = ref('overview')

const tabs = computed<Tab[]>(() => [
  {
    id: 'overview',
    label: 'Обзор',
    icon: GridIcon,
  },
  {
    id: 'facilities',
    label: 'Объекты',
    icon: PlugInIcon,
    badge: customer.value?.facilities_count || 0,
  },
])

const activeFacilitiesCount = computed(() => {
  if (!customer.value) return 0
  return customer.value.facilities.filter(f => f.status === 'active').length
})

const totalGatewaysCount = computed(() => {
  // TODO: Calculate from facilities when gateway data is available
  return 0
})

const fetchCustomerDetails = async () => {
  loading.value = true
  try {
    const id = route.params.id as string
    customer.value = await customersService.getById(id)
  } catch (error) {
    console.error('Error fetching customer details:', error)
    alert('Ошибка при загрузке информации о клиенте')
  } finally {
    loading.value = false
  }
}

const handleEdit = () => {
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
}

const handleEditSuccess = () => {
  fetchCustomerDetails()
}

const handleDelete = async () => {
  if (!customer.value) return

  if (confirm(`Вы уверены, что хотите удалить клиента "${customer.value.customer.name}"? Это также удалит все связанные объекты, шлюзы и ловушки.`)) {
    try {
      await deleteCustomer(customer.value.customer.id)
      router.push('/customers')
    } catch (error) {
      alert('Ошибка при удалении клиента')
    }
  }
}

const getFacilityTypeClass = (type: string) => {
  const classes = {
    warehouse: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
    restaurant: 'bg-orange-50 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400',
    office: 'bg-purple-50 text-purple-700 dark:bg-purple-900/20 dark:text-purple-400',
    retail: 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400',
    industrial: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
  }
  return classes[type as keyof typeof classes] || classes.office
}

const getFacilityStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

const getFacilityStatusDotClass = (status: string) => {
  const classes = {
    active: 'bg-success-500',
    inactive: 'bg-gray-500',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

onMounted(() => {
  fetchCustomerDetails()
})
</script>
