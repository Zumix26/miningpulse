<template>
  <component-card title="График инцидентов">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <div class="flex items-center gap-2">
        <button
          v-for="period in periods"
          :key="period.value"
          @click="selectedPeriod = period.value"
          :class="[
            'px-4 py-2 rounded-lg text-sm font-medium transition-colors',
            selectedPeriod === period.value
              ? 'bg-brand-500 text-white'
              : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700',
          ]"
        >
          {{ period.label }}
        </button>
      </div>
    </div>
    <VueApexCharts
      type="area"
      height="310"
      :options="chartOptions"
      :series="series"
    />
  </component-card>
</template>

<script setup lang="ts">
import { ref, onMounted, watch, computed } from 'vue'
import { useIncidentEvents } from '@/composables/useIncidentEvents'
import ComponentCard from '@/components/common/ComponentCard.vue'
import VueApexCharts from 'vue3-apexcharts'
import { formatDate } from '@/utils/dateFormat'

const periods = [
  { label: 'Последние 7 дней', value: 7 },
  { label: 'Последние 30 дней', value: 30 },
  { label: 'Последние 90 дней', value: 90 },
]

const selectedPeriod = ref(30)
const { events, fetchEvents } = useIncidentEvents()

// Вычисляем timeseries данные на клиенте
const timeSeriesData = computed(() => {
  const endDate = new Date()
  const startDate = new Date()
  startDate.setDate(startDate.getDate() - selectedPeriod.value)

  // Фильтруем инциденты по периоду
  const filteredEvents = events.value.filter((event) => {
    const eventDate = new Date(event.detected_at)
    return eventDate >= startDate && eventDate <= endDate
  })

  // Группируем по датам
  const eventsByDate: Record<string, number> = {}
  filteredEvents.forEach((event) => {
    const date = new Date(event.detected_at).toISOString().split('T')[0]
    eventsByDate[date] = (eventsByDate[date] || 0) + 1
  })

  // Создаем массив всех дат в периоде
  const dates: string[] = []
  const counts: number[] = []
  const currentDate = new Date(startDate)

  while (currentDate <= endDate) {
    const dateStr = currentDate.toISOString().split('T')[0]
    dates.push(formatDate(dateStr))
    counts.push(eventsByDate[dateStr] || 0)
    currentDate.setDate(currentDate.getDate() + 1)
  }

  return { dates, counts }
})

const series = computed(() => [
  {
    name: 'Инциденты',
    data: timeSeriesData.value.counts,
  },
])

const chartOptions = computed(() => ({
  legend: {
    show: false,
    position: 'top' as const,
  },
  colors: ['#465FFF'],
  chart: {
    fontFamily: 'Outfit, sans-serif',
    type: 'area' as const,
    toolbar: {
      show: false,
    },
  },
  fill: {
    gradient: {
      enabled: true,
      opacityFrom: 0.55,
      opacityTo: 0,
    },
  },
  responsive: [
    {
      breakpoint: 1024,
      options: {
        chart: {
          height: 300,
        },
      },
    },
    {
      breakpoint: 1366,
      options: {
        chart: {
          height: 320,
        },
      },
    },
  ],
  stroke: {
    width: [2],
    curve: 'straight' as const,
  },
  markers: {
    size: 0,
  },
  grid: {
    strokeDashArray: 5,
    xaxis: {
      lines: {
        show: false,
      },
    },
    yaxis: {
      lines: {
        show: true,
      },
    },
  },
  dataLabels: {
    enabled: false,
  },
  xaxis: {
    type: 'category' as const,
    categories: timeSeriesData.value.dates,
    axisBorder: {
      show: false,
    },
    axisTicks: {
      show: false,
    },
  },
  yaxis: {
    title: {
      text: 'Количество инцидентов',
      style: {
        fontSize: '13px',
        fontWeight: 500,
      },
    },
  },
}))

watch(selectedPeriod, () => {
  // При изменении периода перезагружаем инциденты
  fetchEvents()
})

onMounted(() => {
  fetchEvents()
})
</script>
