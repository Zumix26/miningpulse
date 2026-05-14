<template>
  <div class="max-w-full overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800">
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Название</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Тип</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Шлюз</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Объект</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Клиент</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Батарея</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Отловов</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="loading" class="border-b border-gray-200 dark:border-gray-700">
          <td colspan="9" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Загрузка...
          </td>
        </tr>
        <tr
          v-else-if="traps.length === 0"
          class="border-b border-gray-200 dark:border-gray-700"
        >
          <td colspan="9" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Нет ловушек. Создайте первую ловушку
          </td>
        </tr>
        <tr
          v-else
          v-for="trap in traps"
          :key="trap.id"
          class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
        >
          <td class="px-4 py-5">
            <router-link
              :to="`/traps/${trap.id}`"
              class="font-medium text-brand-500 hover:text-brand-600"
            >
              {{ trap.name }}
            </router-link>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ trap.hardware_id }}
            </p>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex rounded-full px-3 py-1 text-sm font-medium"
              :class="getTrapTypeClass(trap.type)"
            >
              {{ TRAP_TYPE_LABELS[trap.type] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex rounded-full px-3 py-1 text-sm font-medium"
              :class="getStatusClass(trap.status)"
            >
              {{ TRAP_STATUS_LABELS[trap.status] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <router-link
              :to="`/gateways/${trap.gateway_id}`"
              class="text-brand-500 hover:text-brand-600"
            >
              {{ getGatewayName(trap.gateway_id) }}
            </router-link>
          </td>
          <td class="px-4 py-5">
            <router-link
              v-if="getFacilityForTrap(trap.gateway_id)"
              :to="`/facilities/${getFacilityForTrap(trap.gateway_id)?.id}`"
              class="text-brand-500 hover:text-brand-600"
            >
              {{ getFacilityForTrap(trap.gateway_id)?.name }}
            </router-link>
            <span v-else class="text-sm text-gray-500 dark:text-gray-400">
              Не указан
            </span>
          </td>
          <td class="px-4 py-5">
            <router-link
              v-if="getCustomerForTrap(trap.gateway_id)"
              :to="`/customers/${getCustomerForTrap(trap.gateway_id)?.id}`"
              class="text-brand-500 hover:text-brand-600"
            >
              {{ getCustomerForTrap(trap.gateway_id)?.name }}
            </router-link>
            <span v-else class="text-sm text-gray-500 dark:text-gray-400">
              Не указан
            </span>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <div class="h-2 w-20 rounded-full bg-gray-200 dark:bg-gray-700">
                <div
                  class="h-full rounded-full transition-all"
                  :class="getBatteryColorClass(trap.battery_level)"
                  :style="{ width: `${trap.battery_level}%` }"
                ></div>
              </div>
              <span class="text-sm text-gray-800 dark:text-white">
                {{ trap.battery_level }}%
              </span>
            </div>
          </td>
          <td class="px-4 py-5">
            <span class="font-semibold text-gray-800 dark:text-white">
              {{ trap.total_catches }}
            </span>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <button
                @click="$emit('trigger', trap)"
                class="rounded-lg p-2 text-success-500 hover:bg-success-50 dark:hover:bg-success-900/20"
                title="Тестовое срабатывание"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 10V3L4 14h7v7l9-11h-7z"
                  />
                </svg>
              </button>
              <button
                @click="$emit('edit', trap)"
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
                @click="$emit('delete', trap)"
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
import { computed } from 'vue'
import type { Trap } from '@/types/trap.types'
import type { Gateway } from '@/types/gateway.types'
import type { Facility } from '@/types/facility.types'
import type { Customer } from '@/types/customer.types'
import { TRAP_TYPE_LABELS, TRAP_STATUS_LABELS } from '@/constants/labels'

interface Props {
  traps: Trap[]
  gateways: Gateway[]
  facilities: Facility[]
  customers: Customer[]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
})

defineEmits<{
  edit: [trap: Trap]
  delete: [trap: Trap]
  trigger: [trap: Trap]
}>()

const getGatewayName = (gatewayId: string) => {
  const gateway = props.gateways.find((g) => g.id === gatewayId)
  return gateway?.name || 'Неизвестный шлюз'
}

const getTrapTypeClass = (type: string) => {
  const classes = {
    rat: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    mouse: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    insect: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
  }
  return classes[type as keyof typeof classes] || classes.insect
}

const getStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
    maintenance: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    faulty: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

const getBatteryColorClass = (level: number) => {
  if (level >= 60) return 'bg-success-500'
  if (level >= 30) return 'bg-warning-500'
  return 'bg-error-500'
}

const getFacilityForTrap = (gatewayId: string) => {
  const gateway = props.gateways.find((g) => g.id === gatewayId)
  if (!gateway || !gateway.facility_id) return null
  return props.facilities.find((f) => f.id === gateway.facility_id)
}

const getCustomerForTrap = (gatewayId: string) => {
  const facility = getFacilityForTrap(gatewayId)
  if (!facility || !facility.customer_id) return null
  return props.customers.find((c) => c.id === facility.customer_id)
}
</script>
