<template>
  <div
    class="fixed right-4 top-20 z-[100000] flex w-full max-w-sm flex-col gap-3"
    aria-live="polite"
  >
    <transition-group name="toast">
      <div
        v-for="item in notifications"
        :key="item.id"
        class="rounded-xl border border-error-300 bg-error-50 p-4 shadow-lg dark:border-error-700 dark:bg-error-900/20"
      >
        <div class="flex items-start justify-between gap-2">
          <div class="min-w-0 flex-1">
            <p class="text-xs font-medium uppercase tracking-wide text-error-600 dark:text-error-400">
              {{ INCIDENT_TYPE_LABELS[item.event.type] ?? 'Инцидент' }}
            </p>
            <p class="mt-1 font-semibold text-error-800 dark:text-error-200">
              {{ nodeDisplayName(item) }}
            </p>
            <p class="mt-0.5 text-sm text-error-700 dark:text-error-300">
              {{ formatTime(item.event.detected_at ?? null) }}
            </p>
            <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-xs text-error-600 dark:text-error-400">
              <span v-if="item.event.battery_level != null">
                Батарея: {{ item.event.battery_level }}%
              </span>
              <span v-if="item.event.rssi != null">RSSI: {{ item.event.rssi }} dBm</span>
            </div>
          </div>
          <button
            type="button"
            :aria-label="'Закрыть'"
            class="shrink-0 rounded p-1 text-error-600 hover:bg-error-100 hover:text-error-800 dark:text-error-400 dark:hover:bg-error-800/50 dark:hover:text-error-200"
            @click="removeNotification(item.id)"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
      </div>
    </transition-group>
  </div>
</template>

<script setup lang="ts">
import { useEventNotifications } from '@/composables/useEventNotifications'
import { formatTime } from '@/utils/dateFormat'
import { INCIDENT_TYPE_LABELS } from '@/constants/labels'
import type { EventNotificationItem } from '@/composables/useEventNotifications'

const { notifications, removeNotification } = useEventNotifications()

function nodeDisplayName(item: EventNotificationItem): string {
  if (item.nodeName) return item.nodeName
  return item.event.sensor_node?.name || 'Узел'
}
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.25s ease;
}
.toast-enter-from {
  opacity: 0;
  transform: translateX(100%);
}
.toast-leave-to {
  opacity: 0;
  transform: translateX(100%);
}
.toast-move {
  transition: transform 0.25s ease;
}
</style>
