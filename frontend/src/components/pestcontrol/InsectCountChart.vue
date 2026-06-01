<template>
  <div>
    <div v-if="loading" class="flex h-48 items-center justify-center text-gray-500 dark:text-gray-400">
      Загрузка статистики...
    </div>
    <div v-else-if="stats.length === 0" class="flex h-48 items-center justify-center text-gray-500 dark:text-gray-400">
      {{ emptyText }}
    </div>
    <div v-else>
      <div class="mb-3 flex items-center justify-between">
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
          {{ totalLabel }}:
          <span class="ml-1 font-bold text-gray-900 dark:text-white">{{ total }}</span>
        </span>
      </div>
      <VueApexCharts type="bar" height="220" :options="chartOptions" :series="series" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import VueApexCharts from 'vue3-apexcharts'

const props = defineProps<{
  stats: { date: string; total: number }[]
  loading: boolean
  seriesLabel?: string
  totalLabel?: string
  tooltipSuffix?: string
  emptyText?: string
  color?: string
}>()

const seriesLabel = computed(() => props.seriesLabel ?? 'Значений')
const totalLabel = computed(() => props.totalLabel ?? 'Всего за период')
const tooltipSuffix = computed(() => props.tooltipSuffix ?? 'шт.')
const emptyText = computed(() => props.emptyText ?? 'Данных пока нет')
const color = computed(() => props.color ?? '#465FFF')

const total = computed(() => props.stats.reduce((sum, s) => sum + s.total, 0))

const series = computed(() => [
  {
    name: seriesLabel.value,
    data: props.stats.map((s) => s.total),
  },
])

const chartOptions = computed(() => ({
  chart: {
    toolbar: { show: false },
    background: 'transparent',
  },
  theme: { mode: 'light' },
  plotOptions: {
    bar: { borderRadius: 4, columnWidth: '50%' },
  },
  dataLabels: { enabled: false },
  xaxis: {
    categories: props.stats.map((s) => s.date),
    labels: { style: { fontSize: '11px' } },
  },
  yaxis: {
    min: 0,
    tickAmount: 4,
    labels: { style: { fontSize: '11px' } },
  },
  colors: [color.value],
  grid: {
    borderColor: '#e5e7eb',
    strokeDashArray: 4,
  },
  tooltip: {
    y: { formatter: (val: number) => `${val} ${tooltipSuffix.value}` },
  },
}))
</script>
