<template>
  <div class="space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Документы</h3>
      <button class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600">
        Загрузить документ
      </button>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <div class="rounded-lg bg-gray-100 p-8 text-center dark:bg-gray-700">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
        <p class="mt-4 text-gray-500 dark:text-gray-400">
          Документы, договоры, акты выполненных работ
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Future implementation: Document upload/download, contracts, reports
</script>
