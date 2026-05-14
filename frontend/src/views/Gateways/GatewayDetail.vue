<template>
  <admin-layout>
    <div class="mb-6">
      <button
        @click="$router.back()"
        class="mb-4 text-brand-500 hover:text-brand-600"
      >
        ← Назад к списку
      </button>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Детали шлюза</h1>
    </div>
    <component-card title="Информация о шлюзе">
      <div class="text-center py-8 text-gray-600 dark:text-gray-400">
        Детальная информация будет здесь
      </div>
    </component-card>
  </admin-layout>
</template>

<script setup lang="ts">
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
</script>
