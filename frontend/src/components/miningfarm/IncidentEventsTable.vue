<template>
  <div class="max-w-full overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800">
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Узел</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Тип инцидента</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Время обнаружения</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Батарея</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">RSSI</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="loading" class="border-b border-gray-200 dark:border-gray-700">
          <td colspan="6" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Загрузка...
          </td>
        </tr>
        <tr
          v-else-if="events.length === 0"
          class="border-b border-gray-200 dark:border-gray-700"
        >
          <td colspan="6" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Нет инцидентов
          </td>
        </tr>
        <tr
          v-else
          v-for="event in events"
          :key="event.id"
          class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
        >
          <td class="px-4 py-5">
            <p class="font-medium text-gray-800 dark:text-white">
              {{ event.sensor_node?.name || 'Неизвестный узел' }}
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ event.sensor_node_id }}
            </p>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex rounded-full px-3 py-1 text-sm font-medium"
              :class="getIncidentTypeClass(event.type)"
            >
              {{ INCIDENT_TYPE_LABELS[event.type] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <p class="text-gray-800 dark:text-white">
              {{ formatDate(event.detected_at) }}
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ formatRelativeTime(event.detected_at) }}
            </p>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex rounded-full px-3 py-1 text-sm font-medium"
              :class="getConfirmationStatusClass(event.confirmation_status)"
            >
              {{ CONFIRMATION_STATUS_LABELS[event.confirmation_status] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <div class="h-2 w-20 rounded-full bg-gray-200 dark:bg-gray-700">
                <div
                  class="h-full rounded-full transition-all"
                  :class="getBatteryColorClass(event.battery_level)"
                  :style="{ width: `${event.battery_level}%` }"
                ></div>
              </div>
              <span class="text-sm text-gray-800 dark:text-white">
                {{ event.battery_level }}%
              </span>
            </div>
          </td>
          <td class="px-4 py-5">
            <span class="font-medium text-gray-800 dark:text-white">
              {{ event.rssi }} dBm
            </span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import type { IncidentEvent, IncidentType, ConfirmationStatus } from '@/types/incident-event.types'
import { INCIDENT_TYPE_LABELS, CONFIRMATION_STATUS_LABELS } from '@/constants/labels'
import { formatDate, formatRelativeTime } from '@/utils/dateFormat'

interface Props {
  events: IncidentEvent[]
  loading?: boolean
}

withDefaults(defineProps<Props>(), {
  loading: false,
})

const getIncidentTypeClass = (type: IncidentType) => {
  const classes: Record<IncidentType, string> = {
    overheat: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    smoke: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    intrusion: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
  }
  return classes[type] || classes.intrusion
}

const getConfirmationStatusClass = (status: ConfirmationStatus) => {
  const classes: Record<ConfirmationStatus, string> = {
    pending: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    confirmed: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    false_positive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
    resolved: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
  }
  return classes[status] || classes.pending
}

const getBatteryColorClass = (level: number) => {
  if (level >= 60) return 'bg-success-500'
  if (level >= 30) return 'bg-warning-500'
  return 'bg-error-500'
}
</script>
