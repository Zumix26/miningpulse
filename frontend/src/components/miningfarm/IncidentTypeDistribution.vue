<template>
  <component-card title="Распределение по типам инцидентов">
    <VueApexCharts
      type="donut"
      height="300"
      :options="chartOptions"
      :series="series"
    />
  </component-card>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import { useIncidentEvents } from '@/composables/useIncidentEvents'
import ComponentCard from '@/components/common/ComponentCard.vue'
import VueApexCharts from 'vue3-apexcharts'

const { events, fetchEvents } = useIncidentEvents()

const series = computed(() => [
  events.value.filter((e) => e.type === 'overheat').length,
  events.value.filter((e) => e.type === 'smoke').length,
  events.value.filter((e) => e.type === 'intrusion').length,
])

const chartOptions = ref({
  chart: {
    fontFamily: 'Outfit, sans-serif',
    type: 'donut',
  },
  colors: ['#EF4444', '#F59E0B', '#8B5CF6'],
  labels: ['Перегрев', 'Дым', 'Несанкционированный доступ'],
  legend: {
    show: true,
    position: 'bottom',
  },
  plotOptions: {
    pie: {
      donut: {
        size: '65%',
        background: 'transparent',
      },
    },
  },
  dataLabels: {
    enabled: false,
  },
  responsive: [
    {
      breakpoint: 2600,
      options: {
        chart: {
          width: 380,
        },
      },
    },
    {
      breakpoint: 640,
      options: {
        chart: {
          width: 200,
        },
      },
    },
  ],
})

onMounted(() => {
  fetchEvents()
})
</script>
