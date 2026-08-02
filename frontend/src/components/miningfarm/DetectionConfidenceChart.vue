<template>
  <div>
    <div v-if="loading" class="flex h-48 items-center justify-center text-gray-500 dark:text-gray-400">
      Загрузка снимков...
    </div>
    <div v-else-if="captures.length === 0" class="flex h-48 items-center justify-center text-gray-500 dark:text-gray-400">
      Снимков пока нет
    </div>
    <div v-else>
      <div class="mb-3 flex items-center justify-between">
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
          Средняя уверенность:
          <span class="ml-1 font-bold text-gray-900 dark:text-white">{{ averageConfidencePercent }}%</span>
        </span>
      </div>
      <VueApexCharts type="line" height="220" :options="chartOptions" :series="series" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import VueApexCharts from 'vue3-apexcharts'
import type { VisionCapture } from '@/types/vision-capture.types'
import { formatDate } from '@/utils/dateFormat'

const props = defineProps<{
  captures: VisionCapture[]
  loading: boolean
}>()

// Сортируем снимки по времени съёмки для корректного отображения на графике
const sortedCaptures = computed(() =>
  [...props.captures].sort(
    (a, b) => new Date(a.captured_at).getTime() - new Date(b.captured_at).getTime(),
  ),
)

const confidencesWithValue = computed(() =>
  sortedCaptures.value.filter((c) => c.confidence !== null),
)

const averageConfidencePercent = computed(() => {
  if (confidencesWithValue.value.length === 0) return 0
  const sum = confidencesWithValue.value.reduce((acc, c) => acc + (c.confidence ?? 0), 0)
  return Math.round((sum / confidencesWithValue.value.length) * 100)
})

const series = computed(() => [
  {
    name: 'Уверенность, %',
    data: sortedCaptures.value.map((c) => c.confidence !== null ? Math.round(c.confidence * 100) : 0),
  },
])

const chartOptions = computed(() => ({
  chart: {
    toolbar: { show: false },
    background: 'transparent',
  },
  theme: { mode: 'light' },
  stroke: { width: 2, curve: 'smooth' as const },
  dataLabels: { enabled: false },
  markers: { size: 3 },
  xaxis: {
    categories: sortedCaptures.value.map((c) => formatDate(c.captured_at)),
    labels: { style: { fontSize: '11px' } },
  },
  yaxis: {
    min: 0,
    max: 100,
    tickAmount: 4,
    labels: { style: { fontSize: '11px' }, formatter: (val: number) => `${val}%` },
  },
  colors: ['#465FFF'],
  grid: {
    borderColor: '#e5e7eb',
    strokeDashArray: 4,
  },
  tooltip: {
    y: { formatter: (val: number) => `${val}%` },
  },
}))
</script>
