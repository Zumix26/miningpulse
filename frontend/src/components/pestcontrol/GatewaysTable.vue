<template>
  <div class="max-w-full overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800">
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Название</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Объект</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Клиент</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Ловушек</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Последняя активность</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="loading" class="border-b border-gray-200 dark:border-gray-700">
          <td colspan="7" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Загрузка...
          </td>
        </tr>
        <tr
          v-else-if="gateways.length === 0"
          class="border-b border-gray-200 dark:border-gray-700"
        >
          <td colspan="7" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Нет шлюзов. Создайте первый шлюз
          </td>
        </tr>
        <tr
          v-else
          v-for="gateway in gateways"
          :key="gateway.id"
          class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
        >
          <td class="px-4 py-5">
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
          <td class="px-4 py-5">
            <span
              class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
              :class="getStatusClass(gateway.status)"
            >
              <span
                class="h-2 w-2 rounded-full"
                :class="getStatusDotClass(gateway.status)"
              ></span>
              {{ GATEWAY_STATUS_LABELS[gateway.status] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <router-link
              v-if="getFacilityForGateway(gateway.facility_id)"
              :to="`/facilities/${gateway.facility_id}`"
              class="text-brand-500 hover:text-brand-600"
            >
              {{ getFacilityForGateway(gateway.facility_id)?.name }}
            </router-link>
            <span v-else class="text-sm text-gray-500 dark:text-gray-400">
              Не указан
            </span>
          </td>
          <td class="px-4 py-5">
            <router-link
              v-if="getCustomerForGateway(gateway.facility_id)"
              :to="`/customers/${getCustomerForGateway(gateway.facility_id)?.id}`"
              class="text-brand-500 hover:text-brand-600"
            >
              {{ getCustomerForGateway(gateway.facility_id)?.name }}
            </router-link>
            <span v-else class="text-sm text-gray-500 dark:text-gray-400">
              Не указан
            </span>
          </td>
          <td class="px-4 py-5">
            <span class="font-semibold text-gray-800 dark:text-white">
              {{ gateway.trap_count || 0 }}
            </span>
          </td>
          <td class="px-4 py-5">
            <p class="text-gray-800 dark:text-white">
              {{ formatRelativeTime(gateway.last_seen_at) }}
            </p>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <button
                @click="$emit('edit', gateway)"
                class="rounded-lg p-2 text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-900/20"
                title="Редактировать"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </button>
              <button
                @click="$emit('delete', gateway)"
                class="rounded-lg p-2 text-error-500 hover:bg-error-50 dark:hover:bg-error-900/20"
                title="Удалить"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import type { Gateway } from '@/types/gateway.types'
import type { Facility } from '@/types/facility.types'
import type { Customer } from '@/types/customer.types'
import { GATEWAY_STATUS_LABELS } from '@/constants/labels'
import { formatRelativeTime } from '@/utils/dateFormat'

interface Props {
  gateways: Gateway[]
  facilities: Facility[]
  customers: Customer[]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
})

defineEmits<{
  edit: [gateway: Gateway]
  delete: [gateway: Gateway]
}>()

const getStatusClass = (status: string) => {
  const classes = {
    online: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    offline: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    maintenance: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
  }
  return classes[status as keyof typeof classes] || classes.offline
}

const getStatusDotClass = (status: string) => {
  const classes = {
    online: 'bg-success-500',
    offline: 'bg-error-500',
    maintenance: 'bg-warning-500',
  }
  return classes[status as keyof typeof classes] || classes.offline
}

const getFacilityForGateway = (facilityId: string | null) => {
  if (!facilityId) return null
  return props.facilities.find((f) => f.id === facilityId)
}

const getCustomerForGateway = (facilityId: string | null) => {
  const facility = getFacilityForGateway(facilityId)
  if (!facility || !facility.customer_id) return null
  return props.customers.find((c) => c.id === facility.customer_id)
}
</script>
