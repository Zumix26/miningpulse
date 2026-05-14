<template>
  <admin-layout>
    <div class="mb-6">
      <button @click="$router.back()" class="mb-4 text-brand-500 hover:text-brand-600">
        ← Назад к списку
      </button>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Детали ловушки</h1>
    </div>

    <div v-if="loading" class="py-16 text-center text-gray-500 dark:text-gray-400">
      Загрузка...
    </div>

    <div v-else-if="!trap" class="py-16 text-center text-gray-500 dark:text-gray-400">
      Ловушка не найдена
    </div>

    <template v-else>
      <!-- Trap info -->
      <component-card :title="trap.name" class="mb-6">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Hardware ID</p>
            <p class="mt-1 font-mono text-sm text-gray-800 dark:text-white">
              {{ trap.hardware_id }}
            </p>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Тип</p>
            <span
              class="mt-1 inline-flex rounded-full px-3 py-1 text-sm font-medium"
              :class="getTrapTypeClass(trap.type)"
            >
              {{ TRAP_TYPE_LABELS[trap.type] }}
            </span>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Статус</p>
            <span
              class="mt-1 inline-flex rounded-full px-3 py-1 text-sm font-medium"
              :class="getStatusClass(trap.status)"
            >
              {{ TRAP_STATUS_LABELS[trap.status] }}
            </span>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Батарея</p>
            <div class="mt-2 flex items-center gap-2">
              <div class="h-2 w-24 rounded-full bg-gray-200 dark:bg-gray-700">
                <div
                  class="h-full rounded-full transition-all"
                  :class="getBatteryColorClass(trap.battery_level)"
                  :style="{ width: `${trap.battery_level}%` }"
                ></div>
              </div>
              <span class="text-sm text-gray-800 dark:text-white">{{ trap.battery_level }}%</span>
            </div>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Всего отловов</p>
            <p class="mt-1 text-2xl font-semibold text-gray-800 dark:text-white">
              {{ trap.total_catches }}
            </p>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Последнее событие</p>
            <p class="mt-1 text-sm text-gray-800 dark:text-white">
              {{ trap.last_event_at ? formatDate(trap.last_event_at) : '—' }}
            </p>
          </div>
          <div v-if="trap.location">
            <p class="text-xs text-gray-500 dark:text-gray-400">Координаты</p>
            <p class="mt-1 font-mono text-sm text-gray-800 dark:text-white">
              {{ trap.location.latitude }}, {{ trap.location.longitude }}
            </p>
          </div>
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Добавлена</p>
            <p class="mt-1 text-sm text-gray-800 dark:text-white">
              {{ formatDate(trap.created_at) }}
            </p>
          </div>
        </div>
      </component-card>

      <!-- Photos -->
      <component-card title="Фотографии с камеры">
        <div class="mb-4 flex justify-end">
          <live-camera-capture :trap-id="trapId" @uploaded="reloadPhotos" />
        </div>
        <trap-photos-gallery :photos="photos" :loading="photosLoading" />
      </component-card>
    </template>
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import TrapPhotosGallery from '@/components/pestcontrol/TrapPhotosGallery.vue'
import LiveCameraCapture from '@/components/pestcontrol/LiveCameraCapture.vue'
import { trapsService } from '@/services/traps.service'
import { trapPhotosService } from '@/services/trap-photos.service'
import { TRAP_TYPE_LABELS, TRAP_STATUS_LABELS } from '@/constants/labels'
import type { Trap } from '@/types/trap.types'
import type { TrapPhoto } from '@/types/trap-photo.types'

const route = useRoute()
const trapId = route.params.id as string

const trap = ref<Trap | null>(null)
const loading = ref(true)
const photos = ref<TrapPhoto[]>([])
const photosLoading = ref(true)

function formatDate(iso: string): string {
  return new Date(iso).toLocaleString('ru-RU', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function getTrapTypeClass(type: string) {
  const classes: Record<string, string> = {
    rat: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    mouse: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    insect: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
  }
  return classes[type] ?? classes.insect
}

function getStatusClass(status: string) {
  const classes: Record<string, string> = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
    maintenance: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    faulty: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
  }
  return classes[status] ?? classes.inactive
}

function getBatteryColorClass(level: number) {
  if (level >= 60) return 'bg-success-500'
  if (level >= 30) return 'bg-warning-500'
  return 'bg-error-500'
}

async function reloadPhotos() {
  photosLoading.value = true
  try {
    photos.value = await trapPhotosService.getByTrapId(trapId)
  } finally {
    photosLoading.value = false
  }
}

onMounted(async () => {
  const [trapResult, photosResult] = await Promise.allSettled([
    trapsService.getById(trapId),
    trapPhotosService.getByTrapId(trapId),
  ])

  if (trapResult.status === 'fulfilled') {
    trap.value = trapResult.value
  }
  loading.value = false

  if (photosResult.status === 'fulfilled') {
    photos.value = photosResult.value
  }
  photosLoading.value = false
})
</script>
