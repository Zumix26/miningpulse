<template>
  <component-card title="Статус шлюзов">
    <div class="space-y-4">
      <!-- Online -->
      <div class="flex items-center justify-between rounded-lg bg-success-50 p-4 dark:bg-success-900/10">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-success-500/10">
            <svg class="h-5 w-5 text-success-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </div>
          <span class="font-medium text-gray-800 dark:text-white">Онлайн</span>
        </div>
        <span class="text-2xl font-bold text-success-500">{{ stats.online }}</span>
      </div>

      <!-- Offline -->
      <div class="flex items-center justify-between rounded-lg bg-error-50 p-4 dark:bg-error-900/10">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-error-500/10">
            <svg class="h-5 w-5 text-error-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
          <span class="font-medium text-gray-800 dark:text-white">Оффлайн</span>
        </div>
        <span class="text-2xl font-bold text-error-500">{{ stats.offline }}</span>
      </div>

      <!-- Maintenance -->
      <div class="flex items-center justify-between rounded-lg bg-warning-50 p-4 dark:bg-warning-900/10">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 items-center justify-center rounded-full bg-warning-500/10">
            <svg class="h-5 w-5 text-warning-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
          <span class="font-medium text-gray-800 dark:text-white">На обслуживании</span>
        </div>
        <span class="text-2xl font-bold text-warning-500">{{ stats.maintenance }}</span>
      </div>
    </div>
  </component-card>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useGateways } from '@/composables/useGateways'
import ComponentCard from '@/components/common/ComponentCard.vue'

const { statistics: stats, fetchGateways } = useGateways()

onMounted(() => {
  fetchGateways()
})
</script>
