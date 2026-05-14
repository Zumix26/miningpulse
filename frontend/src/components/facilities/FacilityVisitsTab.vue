<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Календарь визитов</h3>
      <button class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600">
        Запланировать визит
      </button>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <div class="rounded-lg bg-gray-100 p-8 text-center dark:bg-gray-700">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <p class="mt-4 text-gray-500 dark:text-gray-400">
          Расписание визитов техников для обслуживания
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Future implementation: Visit scheduling, technician calendar, service history
</script>
