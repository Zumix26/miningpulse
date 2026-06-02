<template>
  <div class="max-w-full overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800">
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">ID устройства</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Тип</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Подключение</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Последняя активность</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="loading" class="border-b border-gray-200 dark:border-gray-700">
          <td colspan="6" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">Загрузка...</td>
        </tr>
        <tr v-else-if="traps.length === 0" class="border-b border-gray-200 dark:border-gray-700">
          <td colspan="6" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">Нет ловушек</td>
        </tr>
        <tr
          v-else
          v-for="trap in traps"
          :key="trap.id"
          class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
        >
          <td class="px-4 py-5">
            <p class="font-medium text-gray-800 dark:text-white">{{ trap.hardware_id }}</p>
            <p class="text-xs text-gray-400">{{ trap.id }}</p>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-sm font-medium"
              :class="trap.device_type === 'photo_trap'
                ? 'bg-purple-50 text-purple-700 dark:bg-purple-900/20 dark:text-purple-400'
                : 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400'"
            >
              <svg v-if="trap.device_type === 'photo_trap'" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ TRAP_TYPE_LABELS[trap.device_type] ?? trap.device_type }}
            </span>
          </td>
          <td class="px-4 py-5">
            <span class="inline-flex rounded-full px-3 py-1 text-sm font-medium" :class="getStatusClass(trap.status)">
              {{ TRAP_STATUS_LABELS[trap.status] ?? trap.status }}
            </span>
          </td>
          <td class="px-4 py-5 text-sm text-gray-600 dark:text-gray-400">
            {{ trap.connection_type === 'gateway' ? 'Через шлюз' : 'Сеть' }}
          </td>
          <td class="px-4 py-5 text-gray-600 dark:text-gray-400">
            <template v-if="trap.device_type === 'photo_trap'">
              <span class="text-xs text-purple-500 dark:text-purple-400">Фото: </span>
              {{ formatRelativeTime(trap.last_photo_at) }}
            </template>
            <template v-else>
              {{ formatRelativeTime(trap.last_seen_at) }}
            </template>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <button
                v-if="trap.device_type === 'mouse_trap'"
                @click="$emit('viewEvents', trap)"
                class="rounded-lg p-2 text-amber-500 hover:bg-amber-50 dark:hover:bg-amber-900/20"
                title="Статистика срабатываний"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
              </button>
              <button
                v-if="trap.device_type === 'photo_trap'"
                @click="$emit('viewPhotos', trap)"
                class="rounded-lg p-2 text-purple-500 hover:bg-purple-50 dark:hover:bg-purple-900/20"
                title="Просмотр фото"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </button>
              <button
                @click="$emit('delete', trap)"
                class="rounded-lg p-2 text-error-500 hover:bg-error-50 dark:hover:bg-error-900/20"
                title="Удалить"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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
import type { Trap } from '@/types/trap.types'
import type { PhotoTrap } from '@/types/photo-trap.types'
import { TRAP_TYPE_LABELS, TRAP_STATUS_LABELS } from '@/constants/labels'
import { formatRelativeTime } from '@/utils/dateFormat'

type AnyTrap = Trap | PhotoTrap

interface Props {
  traps: AnyTrap[]
  loading?: boolean
}

withDefaults(defineProps<Props>(), { loading: false })

defineEmits<{
  delete: [trap: AnyTrap]
  viewPhotos: [trap: AnyTrap]
  viewEvents: [trap: AnyTrap]
}>()

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
    verified: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
    assigned: 'bg-purple-50 text-purple-700 dark:bg-purple-900/20 dark:text-purple-400',
  }
  return classes[status] ?? classes.inactive
}
</script>