<template>
  <component-card title="Последние события">
    <div class="max-w-full overflow-x-auto">
      <table class="w-full table-auto">
        <thead>
          <tr class="border-b border-gray-200 text-left dark:border-gray-700">
            <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Ловушка</th>
            <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Время отлова</th>
            <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Батарея</th>
            <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">RSSI</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-if="loading"
            class="border-b border-gray-200 dark:border-gray-700"
          >
            <td colspan="4" class="px-4 py-4 text-center text-gray-600 dark:text-gray-400">
              Загрузка...
            </td>
          </tr>
          <tr
            v-else-if="events.length === 0"
            class="border-b border-gray-200 dark:border-gray-700"
          >
            <td colspan="4" class="px-4 py-4 text-center text-gray-600 dark:text-gray-400">
              Нет событий
            </td>
          </tr>
          <tr
            v-else
            v-for="event in events.slice(0, 10)"
            :key="event.id"
            class="border-b border-gray-200 dark:border-gray-700"
          >
            <td class="px-4 py-5">
              <p class="text-gray-800 dark:text-white">
                {{ event.trap?.name || 'Неизвестная ловушка' }}
              </p>
              <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ event.trap?.type || '-' }}
              </p>
            </td>
            <td class="px-4 py-5">
              <p class="text-gray-800 dark:text-white">{{ formatDate(event.caught_at) }}</p>
            </td>
            <td class="px-4 py-5">
              <div class="flex items-center gap-2">
                <div class="h-2 w-24 rounded-full bg-gray-200 dark:bg-gray-700">
                  <div
                    class="h-full rounded-full transition-all"
                    :class="getBatteryColorClass(event.battery_level)"
                    :style="{ width: `${event.battery_level}%` }"
                  ></div>
                </div>
                <span class="text-sm text-gray-800 dark:text-white">{{ event.battery_level }}%</span>
              </div>
            </td>
            <td class="px-4 py-5">
              <p class="text-gray-800 dark:text-white">{{ event.rssi }}</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </component-card>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { eventsService } from '@/services/events.service'
import type { TrapEvent } from '@/types/event.types'
import ComponentCard from '@/components/common/ComponentCard.vue'
import { formatDate } from '@/utils/dateFormat'

const events = ref<TrapEvent[]>([])
const loading = ref(false)

const getBatteryColorClass = (level: number) => {
  if (level >= 60) return 'bg-success-500'
  if (level >= 30) return 'bg-warning-500'
  return 'bg-error-500'
}

const fetchEvents = async () => {
  loading.value = true
  try {
    events.value = await eventsService.getAll({ limit: 10 })
  } catch (error) {
    console.error('Error fetching events:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchEvents()
})
</script>
