<template>
  <div class="flex h-full gap-4">
    <!-- Sidebar: devices -->
    <div class="w-56 shrink-0 overflow-y-auto rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-900">
      <div class="border-b border-gray-200 px-3 py-2 dark:border-gray-700">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Устройства</p>
      </div>

      <!-- Unplaced devices -->
      <div class="p-2">
        <p class="mb-1 text-xs text-gray-400">Не размещены</p>
        <div
          v-for="d in unplacedDevices"
          :key="d.id"
          @click="selectedDevice = selectedDevice?.id === d.id ? null : d"
          :class="[
            'mb-1 cursor-pointer rounded-lg border px-2 py-1.5 text-xs transition-colors',
            selectedDevice?.id === d.id
              ? 'border-brand-400 bg-brand-50 text-brand-700 dark:bg-brand-900/20 dark:text-brand-400'
              : 'border-gray-200 text-gray-700 hover:border-gray-300 dark:border-gray-700 dark:text-gray-300',
          ]"
        >
          <p class="font-medium">{{ d.hardware_id }}</p>
          <p class="text-gray-400">{{ DEVICE_TYPE_LABELS[d.type] ?? d.type }}</p>
        </div>
        <p v-if="unplacedDevices.length === 0" class="text-xs text-gray-400 italic">Все размещены</p>
      </div>

      <div class="border-t border-gray-200 p-2 dark:border-gray-700">
        <p class="mb-1 text-xs text-gray-400">На плане</p>
        <div
          v-for="d in placedDevices"
          :key="d.id"
          class="group mb-1 flex items-center justify-between rounded-lg border border-gray-200 px-2 py-1.5 text-xs dark:border-gray-700"
        >
          <div>
            <p class="font-medium text-gray-700 dark:text-gray-300">{{ d.hardware_id }}</p>
            <p class="text-gray-400">{{ DEVICE_TYPE_LABELS[d.type] ?? d.type }}</p>
          </div>
          <button
            @click="$emit('removeDevice', d.id)"
            class="hidden text-error-400 hover:text-error-600 group-hover:block"
            title="Убрать с плана"
          >
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>
        <p v-if="placedDevices.length === 0" class="text-xs text-gray-400 italic">Пусто</p>
      </div>
    </div>

    <!-- Layout canvas -->
    <div class="relative flex-1 overflow-hidden rounded-lg border border-gray-200 bg-gray-100 dark:border-gray-700 dark:bg-gray-800">
      <div
        v-if="selectedDevice"
        class="absolute left-0 right-0 top-0 z-10 bg-brand-500/90 px-3 py-1.5 text-center text-xs text-white"
      >
        Выбрано: <b>{{ selectedDevice.hardware_id }}</b> — кликните на план для размещения
        <button @click="selectedDevice = null" class="ml-2 underline">Отмена</button>
      </div>

      <img
        ref="imageRef"
        :src="imageUrl"
        class="h-full w-full object-contain"
        :class="selectedDevice ? 'cursor-crosshair' : 'cursor-default'"
        @click="handlePlanClick"
        @load="imageLoaded = true"
      />

      <!-- Device markers -->
      <template v-if="imageLoaded || placedDevices.length > 0">
        <div
          v-for="d in placedDevices"
          :key="d.id"
          :style="{ left: d.x_coord + '%', top: d.y_coord + '%' }"
          class="absolute -translate-x-1/2 -translate-y-1/2"
        >
          <div
            class="group relative flex h-7 w-7 items-center justify-center rounded-full border-2 border-white shadow-md transition-transform hover:scale-110"
            :class="markerClass(d.type)"
            :title="d.hardware_id"
          >
            <svg v-if="d.type === 'vision_node'" class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <svg v-else-if="d.type === 'gateway'" class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
            </svg>
            <svg v-else class="h-3.5 w-3.5 text-white" fill="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="5"/>
            </svg>

            <!-- Tooltip -->
            <div class="absolute bottom-full left-1/2 mb-1 hidden -translate-x-1/2 whitespace-nowrap rounded bg-gray-900 px-2 py-1 text-xs text-white group-hover:block">
              {{ d.hardware_id }}
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import type { RackLayoutDevice } from '@/types/rack-layout.types'

interface Props {
  imageUrl: string
  placedDevices: RackLayoutDevice[]
  allDevices: Array<{ id: string; hardware_id: string; type: string; rack_layout_id?: string | null }>
}

const props = defineProps<Props>()

const emit = defineEmits<{
  placeDevice: [deviceId: string, x: number, y: number]
  removeDevice: [deviceId: string]
}>()

const imageRef = ref<HTMLImageElement | null>(null)
const imageLoaded = ref(false)
const selectedDevice = ref<{ id: string; hardware_id: string } | null>(null)

const DEVICE_TYPE_LABELS: Record<string, string> = {
  rack_sensor_node: 'Узел датчика',
  vision_node: 'Узел видеофиксации',
  gateway: 'Шлюз',
}

const placedIds = computed(() => new Set(props.placedDevices.map((d) => d.id)))

const unplacedDevices = computed(() =>
  props.allDevices.filter((d) => !placedIds.value.has(d.id) && !d.rack_layout_id),
)

const handlePlanClick = (event: MouseEvent) => {
  if (!selectedDevice.value || !imageRef.value) return

  const rect = imageRef.value.getBoundingClientRect()
  const x = ((event.clientX - rect.left) / rect.width) * 100
  const y = ((event.clientY - rect.top) / rect.height) * 100

  emit('placeDevice', selectedDevice.value.id, Math.round(x * 100) / 100, Math.round(y * 100) / 100)
  selectedDevice.value = null
}

onMounted(() => {
  if (imageRef.value?.complete) imageLoaded.value = true
})

const markerClass = (type: string) => {
  if (type === 'vision_node') return 'bg-purple-500'
  if (type === 'gateway') return 'bg-green-500'
  return 'bg-blue-500'
}
</script>
