<template>
  <admin-layout>
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <!-- Node Metrics - Top Row -->
      <div class="col-span-12">
        <node-metrics />
      </div>

      <!-- Gateway Status Cards -->
      <div class="col-span-12 md:col-span-6 xl:col-span-4">
        <gateway-status-cards />
      </div>

      <!-- Incident Type Distribution Chart -->
      <div class="col-span-12 md:col-span-6 xl:col-span-4">
        <incident-type-distribution />
      </div>

      <!-- Quick Stats Card -->
      <div class="col-span-12 xl:col-span-4">
        <component-card title="Быстрая статистика" class="h-full">
          <div class="space-y-4">
            <div class="flex justify-between items-center">
              <span class="text-sm text-gray-600 dark:text-gray-400">Офлайн узлов</span>
              <span class="text-xl font-bold text-error-500">{{ offlineNodesCount }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-sm text-gray-600 dark:text-gray-400">Всего инцидентов</span>
              <span class="text-xl font-bold text-brand-500">{{ totalIncidents }}</span>
            </div>
          </div>
        </component-card>
      </div>

      <!-- Incident Events Time Series Chart - Full Width -->
      <div class="col-span-12">
        <incident-events-time-series-chart />
      </div>

      <!-- Recent Incidents Table -->
      <div class="col-span-12">
        <recent-incidents-table />
      </div>
    </div>
  </admin-layout>
</template>

<script setup lang="ts">
import { onMounted, computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import NodeMetrics from '@/components/miningfarm/NodeMetrics.vue'
import GatewayStatusCards from '@/components/miningfarm/GatewayStatusCards.vue'
import IncidentTypeDistribution from '@/components/miningfarm/IncidentTypeDistribution.vue'
import IncidentEventsTimeSeriesChart from '@/components/miningfarm/IncidentEventsTimeSeriesChart.vue'
import RecentIncidentsTable from '@/components/miningfarm/RecentIncidentsTable.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import { useRackSensorNodes } from '@/composables/useRackSensorNodes'
import { useIncidentEvents } from '@/composables/useIncidentEvents'

const { nodes, fetchNodes } = useRackSensorNodes()
const { events: incidents, fetchEvents: fetchIncidents } = useIncidentEvents()

const offlineNodesCount = computed(() => nodes.value.filter((n) => n.status === 'inactive').length)
const totalIncidents = computed(() => incidents.value.length)

onMounted(() => {
  fetchNodes()
  fetchIncidents()
})
</script>
