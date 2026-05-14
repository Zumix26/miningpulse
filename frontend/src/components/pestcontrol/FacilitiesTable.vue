<template>
  <div class="max-w-full overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800">
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Название</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Тип</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Адрес</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Контакт</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Площадь</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Шлюзы</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Ловушки</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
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
          v-else-if="facilities.length === 0"
          class="border-b border-gray-200 dark:border-gray-700"
        >
          <td colspan="9" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Нет объектов. Создайте первый объект
          </td>
        </tr>
        <tr
          v-else
          v-for="facility in facilities"
          :key="facility.id"
          class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
        >
          <td class="px-4 py-5">
            <router-link
              :to="`/facilities/${facility.id}`"
              class="font-medium text-brand-500 hover:text-brand-600"
            >
              {{ facility.name }}
            </router-link>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
              :class="getTypeClass(facility.type)"
            >
              {{ FACILITY_TYPE_LABELS[facility.type] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <p class="text-gray-800 dark:text-white">{{ facility.address.city }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ facility.address.street }}
            </p>
          </td>
          <td class="px-4 py-5">
            <p class="text-gray-800 dark:text-white">{{ facility.contact_person }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ facility.contact_phone }}
            </p>
          </td>
          <td class="px-4 py-5">
            <span class="font-semibold text-gray-800 dark:text-white">
              {{ facility.area }} м²
            </span>
          </td>
          <td class="px-4 py-5">
            <span class="font-semibold text-gray-800 dark:text-white">
              {{ getGatewayCount(facility.id) }}
            </span>
          </td>
          <td class="px-4 py-5">
            <span class="font-semibold text-gray-800 dark:text-white">
              {{ getTrapCount(facility.id) }}
            </span>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
              :class="getStatusClass(facility.status)"
            >
              <span
                class="h-2 w-2 rounded-full"
                :class="getStatusDotClass(facility.status)"
              ></span>
              {{ FACILITY_STATUS_LABELS[facility.status] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <button
                @click="$emit('edit', facility)"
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
                @click="$emit('delete', facility)"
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
import type { Facility } from '@/types/facility.types'
import type { Gateway } from '@/types/gateway.types'
import type { Trap } from '@/types/trap.types'
import { FACILITY_TYPE_LABELS, FACILITY_STATUS_LABELS } from '@/constants/labels'

interface Props {
  facilities: Facility[]
  gateways: Gateway[]
  traps: Trap[]
  loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  loading: false,
})

defineEmits<{
  edit: [facility: Facility]
  delete: [facility: Facility]
}>()

const getTypeClass = (type: string) => {
  const classes = {
    warehouse: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
    restaurant: 'bg-orange-50 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400',
    office: 'bg-purple-50 text-purple-700 dark:bg-purple-900/20 dark:text-purple-400',
    retail: 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400',
    industrial: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
  }
  return classes[type as keyof typeof classes] || classes.office
}

const getStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

const getStatusDotClass = (status: string) => {
  const classes = {
    active: 'bg-success-500',
    inactive: 'bg-gray-500',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

const getGatewayCount = (facilityId: string) => {
  return props.gateways.filter((g) => g.facility_id === facilityId).length
}

const getTrapCount = (facilityId: string) => {
  const facilityGateways = props.gateways.filter((g) => g.facility_id === facilityId)
  const gatewayIds = facilityGateways.map((g) => g.id)
  return props.traps.filter((t) => gatewayIds.includes(t.gateway_id)).length
}
</script>
