<template>
  <div>
    <div v-if="loading" class="py-8 text-center text-gray-500 dark:text-gray-400">
      Загрузка фотографий...
    </div>

    <div v-else-if="photos.length === 0" class="py-8 text-center text-gray-500 dark:text-gray-400">
      Фотографии отсутствуют
    </div>

    <div v-else class="max-w-full overflow-x-auto">
      <table class="w-full table-auto">
        <thead>
          <tr
            class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800"
          >
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">Фото</th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Дата съёмки
            </th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Размер файла
            </th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Результат AI
            </th>
            <th class="px-4 py-3 text-sm font-medium text-gray-800 dark:text-white">
              Загружено
            </th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="photo in photos"
            :key="photo.id"
            class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
          >
            <td class="px-4 py-4">
              <button @click="openLightbox(photo)" class="block">
                <img
                  :src="photo.photo_url"
                  alt="Фото ловушки"
                  class="h-16 w-24 rounded object-cover transition-opacity hover:opacity-80"
                />
              </button>
            </td>
            <td class="px-4 py-4 text-sm text-gray-800 dark:text-white">
              {{ formatDate(photo.captured_at) }}
            </td>
            <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
              {{ formatFileSize(photo.file_size) }}
            </td>
            <td class="px-4 py-4">
              <div v-if="photo.ai_result">
                <span
                  v-if="photo.ai_result.detected"
                  class="inline-flex rounded-full bg-error-50 px-3 py-1 text-sm font-medium text-error-700 dark:bg-error-900/20 dark:text-error-400"
                >
                  Обнаружено
                </span>
                <span
                  v-else
                  class="inline-flex rounded-full bg-success-50 px-3 py-1 text-sm font-medium text-success-700 dark:bg-success-900/20 dark:text-success-400"
                >
                  Чисто
                </span>
                <button
                  @click="toggleAiDetails(photo.id)"
                  class="ml-2 text-xs text-brand-500 hover:text-brand-600"
                >
                  {{ expandedIds.has(photo.id) ? 'Скрыть' : 'Детали' }}
                </button>
                <pre
                  v-if="expandedIds.has(photo.id)"
                  class="mt-2 rounded bg-gray-100 p-2 text-xs text-gray-700 dark:bg-gray-800 dark:text-gray-300"
                >{{ JSON.stringify(photo.ai_result, null, 2) }}</pre>
              </div>
              <span v-else class="text-sm text-gray-400 dark:text-gray-500">—</span>
            </td>
            <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">
              {{ formatDate(photo.created_at) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Lightbox -->
    <div
      v-if="lightboxPhoto"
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
          :src="lightboxPhoto.photo_url"
          alt="Фото ловушки"
          class="max-h-[85vh] max-w-full rounded-lg object-contain"
        />
        <div class="mt-2 text-center text-sm text-gray-300">
          {{ formatDate(lightboxPhoto.captured_at) }}
          <span v-if="lightboxPhoto.ai_result" class="ml-3">
            <span v-if="lightboxPhoto.ai_result.detected" class="text-red-400">Обнаружено</span>
            <span v-else class="text-green-400">Чисто</span>
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import type { TrapSnapshot } from '@/types/trap-snapshot.types'

defineProps<{
  photos: TrapSnapshot[]
  loading: boolean
}>()

const expandedIds = ref<Set<string>>(new Set())
const lightboxPhoto = ref<TrapSnapshot | null>(null)

function openLightbox(photo: TrapSnapshot) {
  lightboxPhoto.value = photo
}

function closeLightbox() {
  lightboxPhoto.value = null
}

function toggleAiDetails(id: string) {
  if (expandedIds.value.has(id)) {
    expandedIds.value.delete(id)
  } else {
    expandedIds.value.add(id)
  }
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
