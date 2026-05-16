<template>
  <component-card title="Распределение по типам вредителеsй">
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
import { useTraps } from '@/composables/useTraps'
import ComponentCard from '@/components/common/ComponentCard.vue'
import VueApexCharts from 'vue3-apexcharts'

const { statistics: stats, fetchTraps } = useTraps()

const series = computed(() => [
  stats.value.by_type.rat,
  stats.value.by_type.mouse,
  stats.value.by_type.insect,
])

const chartOptions = ref({
  chart: {
    fontFamily: 'Outfit, sans-serif',
    type: 'donut',
  },
  colors: ['#EF4444', '#F59E0B', '#3B82F6'],
  labels: ['Крысы', 'Мыши', 'Насекомые'],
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
  fetchTraps()
})
</script>
