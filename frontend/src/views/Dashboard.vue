<template>
  <admin-layout>
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <!-- Trap Metrics - Top Row -->
      <div class="col-span-12">
        <trap-metrics />
      </div>

      <!-- Gateway Status Cards -->
      <div class="col-span-12 md:col-span-6 xl:col-span-4">
        <gateway-status-cards />
      </div>

      <!-- Pest Type Distribution Chart -->
      <div class="col-span-12 md:col-span-6 xl:col-span-4">
        <pest-type-distribution />
      </div>

      <!-- Quick Stats Card -->
      <div class="col-span-12 xl:col-span-4">
        <component-card title="Быстрая статистика" class="h-full">
          <div class="space-y-4">
            <div class="flex justify-between items-center">
              <span class="text-sm text-gray-600 dark:text-gray-400">Низкий заряд батареи</span>
              <span class="text-xl font-bold text-error-500">{{ lowBatteryCount }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-sm text-gray-600 dark:text-gray-400">Всего отловов</span>
              <span class="text-xl font-bold text-brand-500">{{ totalCatches }}</span>
            </div>
          </div>
        </component-card>
      </div>

      <!-- Events Time Series Chart - Full Width -->
      <div class="col-span-12">
        <events-time-series-chart />
      </div>

      <!-- Recent Events Table -->
      <div class="col-span-12">
        <recent-events-table />
      </div>
    </div>
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import TrapMetrics from '@/components/pestcontrol/TrapMetrics.vue'
import GatewayStatusCards from '@/components/pestcontrol/GatewayStatusCards.vue'
import PestTypeDistribution from '@/components/pestcontrol/PestTypeDistribution.vue'
import EventsTimeSeriesChart from '@/components/pestcontrol/EventsTimeSeriesChart.vue'
import RecentEventsTable from '@/components/pestcontrol/RecentEventsTable.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import { useTraps } from '@/composables/useTraps'

const { traps, fetchTraps, lowBatteryTraps } = useTraps()

const lowBatteryCount = computed(() => lowBatteryTraps.value.length)
const totalCatches = computed(() =>
  traps.value.reduce((sum, trap) => sum + trap.total_catches, 0),
)

onMounted(() => {
  fetchTraps()
})
</script>
