<template>
  <div>
    <div v-if="loading" class="py-8 text-center text-gray-500 dark:text-gray-400">
      Загрузка снимков...
    </div>

    <div v-else-if="captures.length === 0" class="py-8 text-center text-gray-500 dark:text-gray-400">
      Снимки отсутствуют
    </div>

    <div v-else class="max-w-full overflow-x-auto">
      <table class="w-full table-auto">
        <thead>
          <tr
            class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800"
          >
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">Снимок</th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Дата съёмки
            </th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Размер файла
            </th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Тип обнаружения
            </th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Загружено
            </th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="capture in captures"
            :key="capture.id"
            class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
          >
            <td class="px-4 py-4">
              <button @click="openLightbox(capture)" class="block">
                <img
                  :src="capture.photo_url"
                  alt="Снимок узла видеофиксации"
                  class="h-16 w-24 rounded object-cover transition-opacity hover:opacity-80"
                />
              </button>
            </td>
            <td class="px-4 py-4 text-sm text-gray-800 dark:text-white">
              {{ formatDate(capture.captured_at) }}
            </td>
            <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
              {{ formatFileSize(capture.file_size) }}
            </td>
            <td class="px-4 py-4">
              <span
                v-if="capture.detection_type !== null"
                class="inline-flex rounded-full px-3 py-1 text-sm font-medium"
                :class="getDetectionTypeClass(capture.detection_type)"
              >
                {{ INCIDENT_TYPE_LABELS[capture.detection_type] }}
                <template v-if="capture.confidence !== null"> ({{ Math.round(capture.confidence * 100) }}%)</template>
              </span>
              <span v-else class="text-sm text-gray-400 dark:text-gray-500">анализ...</span>
            </td>
            <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
              {{ formatDate(capture.created_at) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Lightbox -->
    <div
      v-if="lightboxCapture"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/80"
      @click.self="closeLightbox"
    >
      <div class="relative max-h-screen max-w-5xl p-4">
        <button
          @click="closeLightbox"
          class="absolute right-6 top-6 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70"
        >
          ✕
        </button>
        <img
          :src="lightboxCapture.photo_url"
          alt="Снимок узла видеофиксации"
          class="max-h-[85vh] max-w-full rounded-lg object-contain"
        />
        <div class="mt-2 text-center text-sm text-gray-300">
          {{ formatDate(lightboxCapture.captured_at) }}
          <span v-if="lightboxCapture.detection_type !== null" class="ml-3">
            <span class="text-red-400">
              {{ INCIDENT_TYPE_LABELS[lightboxCapture.detection_type] }}
              <template v-if="lightboxCapture.confidence !== null"> ({{ Math.round(lightboxCapture.confidence * 100) }}%)</template>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import type { VisionCapture, DetectionType } from '@/types/vision-capture.types'
import { INCIDENT_TYPE_LABELS } from '@/constants/labels'

defineProps<{
  captures: VisionCapture[]
  loading: boolean
}>()

const lightboxCapture = ref<VisionCapture | null>(null)

function openLightbox(capture: VisionCapture) {
  lightboxCapture.value = capture
}

function closeLightbox() {
  lightboxCapture.value = null
}

function getDetectionTypeClass(type: DetectionType) {
  const classes: Record<string, string> = {
    overheat: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
    smoke: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    intrusion: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
  }
  return classes[type as string] ?? 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400'
}

function formatDate(iso: string): string {
  return new Date(iso).toLocaleString('ru-RU', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

function formatFileSize(bytes: number): string {
  if (bytes >= 1024 * 1024) return `${(bytes / (1024 * 1024)).toFixed(1)} МБ`
  if (bytes >= 1024) return `${(bytes / 1024).toFixed(1)} КБ`
  return `${bytes} Б`
}
</script>
