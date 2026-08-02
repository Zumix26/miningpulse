<template>
  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <!-- Total Nodes -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Всего узлов</span>
          <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
            {{ stats.total }}
          </h3>
        </div>
        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-900/20">
          <svg class="h-7 w-7 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Active Nodes -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Активные</span>
          <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
            {{ stats.by_status.active }}
          </h3>
        </div>
        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-success-50 dark:bg-success-900/20">
          <svg class="h-7 w-7 text-success-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Assigned Nodes -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Назначенные</span>
          <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
            {{ stats.by_status.assigned }}
          </h3>
        </div>
        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-warning-50 dark:bg-warning-900/20">
          <svg class="h-7 w-7 text-warning-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
      </div>
    </div>

    <!-- Inactive Nodes -->
    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-900">
      <div class="flex items-center justify-between">
        <div>
          <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Неактивные</span>
          <h3 class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
            {{ stats.by_status.inactive }}
          </h3>
        </div>
        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-error-50 dark:bg-error-900/20">
          <svg class="h-7 w-7 text-error-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useRackSensorNodes } from '@/composables/useRackSensorNodes'

const { statistics: stats, fetchNodes } = useRackSensorNodes()

onMounted(() => {
  fetchNodes()
})
</script>
