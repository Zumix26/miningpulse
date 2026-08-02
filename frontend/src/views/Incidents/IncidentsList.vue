<template>
  <admin-layout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Инциденты</h1>
      <div class="flex items-center gap-2">
        <select
          v-model="selectedPeriod"
          @change="fetchEvents()"
          class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm dark:border-gray-700 dark:bg-gray-900"
        >
          <option :value="7">Последние 7 дней</option>
          <option :value="30">Последние 30 дней</option>
          <option :value="90">Последние 90 дней</option>
        </select>
        <button
          @click="fetchEvents()"
          class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600"
        >
          Обновить
        </button>
      </div>
    </div>
    <component-card title="Список инцидентов">
      <incident-events-table :events="events" :loading="loading" />
    </component-card>
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import IncidentEventsTable from '@/components/miningfarm/IncidentEventsTable.vue'
import { useIncidentEvents } from '@/composables/useIncidentEvents'

const { events, loading, fetchEvents: fetchEventsComposable } = useIncidentEvents()

const selectedPeriod = ref(30)

const fetchEvents = async () => {
  const endDate = new Date()
  const startDate = new Date()
  startDate.setDate(startDate.getDate() - selectedPeriod.value)

  await fetchEventsComposable({
    start_date: startDate.toISOString(),
    end_date: endDate.toISOString(),
  })
}

onMounted(() => {
  fetchEvents()
})
</script>
