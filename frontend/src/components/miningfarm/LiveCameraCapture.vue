<template>
  <!-- Trigger button -->
  <button
    @click="openModal"
    class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50"
    :disabled="uploading"
  >
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
      <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
    Сделать фото
  </button>

  <!-- Modal -->
  <teleport to="body">
    <div
      v-if="isOpen"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
      @click.self="closeModal"
    >
      <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl dark:bg-gray-900">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Съёмка в прямом эфире</h3>
          <button
            @click="closeModal"
            class="flex h-8 w-8 items-center justify-center rounded-full text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800"
          >
            ✕
          </button>
        </div>

        <div class="p-6">
          <!-- Camera error -->
          <div
            v-if="cameraError"
            class="mb-4 rounded-lg bg-error-50 p-4 text-sm text-error-700 dark:bg-error-900/20 dark:text-error-400"
          >
            {{ cameraError }}
          </div>

          <!-- Live view or preview -->
          <div class="relative overflow-hidden rounded-xl bg-black">
            <!-- Live video -->
            <video
              v-show="!capturedBlob"
              ref="videoRef"
              autoplay
              playsinline
              muted
              class="h-auto w-full"
            />

            <!-- Captured preview -->
            <img
              v-if="capturedBlob"
              :src="capturedPreviewUrl"
              alt="Снимок"
              class="h-auto w-full"
            />

            <!-- Loading camera indicator -->
            <div
              v-if="!cameraReady && !cameraError && !capturedBlob"
              class="absolute inset-0 flex flex-col items-center justify-center gap-3 text-white"
            >
              <svg class="h-8 w-8 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
              </svg>
              <span class="text-sm">Подключение к камере…</span>
            </div>

            <!-- Recording indicator -->
            <div
              v-if="cameraReady && !capturedBlob"
              class="absolute left-3 top-3 flex items-center gap-2 rounded-full bg-black/50 px-3 py-1 text-xs text-white"
            >
              <span class="h-2 w-2 animate-pulse rounded-full bg-red-500"></span>
              LIVE
            </div>
          </div>

          <!-- Hidden canvas for snapshot -->
          <canvas ref="canvasRef" class="hidden" />

          <!-- Camera selector -->
          <div v-if="cameras.length > 1" class="mt-4">
            <label class="mb-1 block text-xs text-gray-500 dark:text-gray-400">Камера</label>
            <select
              v-model="selectedDeviceId"
              @change="switchCamera"
              class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
            >
              <option v-for="cam in cameras" :key="cam.deviceId" :value="cam.deviceId">
                {{ cam.label || `Камера ${cameras.indexOf(cam) + 1}` }}
              </option>
            </select>
          </div>

          <!-- Upload success message -->
          <div
            v-if="uploadSuccess"
            class="mt-4 rounded-lg bg-success-50 p-3 text-sm text-success-700 dark:bg-success-900/20 dark:text-success-400"
          >
            Фото успешно загружено!
          </div>

          <!-- Upload error -->
          <div
            v-if="uploadError"
            class="mt-4 rounded-lg bg-error-50 p-3 text-sm text-error-700 dark:bg-error-900/20 dark:text-error-400"
          >
            {{ uploadError }}
          </div>

          <!-- Actions -->
          <div class="mt-5 flex items-center justify-end gap-3">
            <!-- Retake -->
            <button
              v-if="capturedBlob"
              @click="retake"
              class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
            >
              Переснять
            </button>

            <!-- Take photo -->
            <button
              v-if="!capturedBlob"
              @click="takePhoto"
              :disabled="!cameraReady"
              class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white hover:bg-brand-600 disabled:opacity-50"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3" />
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
              </svg>
              Снять
            </button>

            <!-- Upload -->
            <button
              v-if="capturedBlob && !uploadSuccess"
              @click="uploadPhoto"
              :disabled="uploading"
              class="inline-flex items-center gap-2 rounded-lg bg-success-500 px-5 py-2 text-sm font-medium text-white hover:bg-success-600 disabled:opacity-50"
            >
              <svg v-if="uploading" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
              </svg>
              <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
              </svg>
              {{ uploading ? 'Загрузка…' : 'Загрузить' }}
            </button>

            <!-- Done after upload -->
            <button
              v-if="uploadSuccess"
              @click="closeModal"
              class="rounded-lg bg-brand-500 px-5 py-2 text-sm font-medium text-white hover:bg-brand-600"
            >
              Готово
            </button>
          </div>
        </div>
      </div>
    </div>
  </teleport>
</template>

<script setup lang="ts">
import { ref, watch, nextTick } from 'vue'

// Примечание: снимки поступают через AMQP от узла видеофиксации, а не через HTTP-загрузку с браузера.
// visionCapturesService здесь не используется — см. заглушку uploadPhoto() ниже.
defineProps<{
  visionNodeId: string
}>()

const emit = defineEmits<{
  uploaded: []
}>()

// Refs
const videoRef = ref<HTMLVideoElement | null>(null)
const canvasRef = ref<HTMLCanvasElement | null>(null)

// State
const isOpen = ref(false)
const cameraReady = ref(false)
const cameraError = ref<string | null>(null)
const cameras = ref<MediaDeviceInfo[]>([])
const selectedDeviceId = ref<string>('')
const stream = ref<MediaStream | null>(null)

const capturedBlob = ref<Blob | null>(null)
const capturedPreviewUrl = ref<string>('')

const uploading = ref(false)
const uploadSuccess = ref(false)
const uploadError = ref<string | null>(null)

async function openModal() {
  isOpen.value = true
  cameraError.value = null
  capturedBlob.value = null
  capturedPreviewUrl.value = ''
  uploadSuccess.value = false
  uploadError.value = null
  await nextTick()
  await startCamera()
}

function closeModal() {
  stopCamera()
  isOpen.value = false
}

async function startCamera(deviceId?: string) {
  stopCamera()
  cameraReady.value = false
  cameraError.value = null

  const constraints: MediaStreamConstraints = {
    video: deviceId
      ? { deviceId: { exact: deviceId } }
      : { facingMode: 'environment', width: { ideal: 1920 }, height: { ideal: 1080 } },
    audio: false,
  }

  try {
    stream.value = await navigator.mediaDevices.getUserMedia(constraints)

    if (videoRef.value) {
      videoRef.value.srcObject = stream.value
      videoRef.value.onloadedmetadata = () => {
        cameraReady.value = true
      }
    }

    // Enumerate cameras after getting permission
    const devices = await navigator.mediaDevices.enumerateDevices()
    cameras.value = devices.filter((d) => d.kind === 'videoinput')
    if (!selectedDeviceId.value && cameras.value.length > 0) {
      selectedDeviceId.value = cameras.value[0].deviceId
    }
  } catch (err: any) {
    if (err.name === 'NotAllowedError') {
      cameraError.value = 'Доступ к камере запрещён. Разрешите доступ в настройках браузера.'
    } else if (err.name === 'NotFoundError') {
      cameraError.value = 'Камера не найдена.'
    } else {
      cameraError.value = `Ошибка камеры: ${err.message}`
    }
  }
}

function stopCamera() {
  if (stream.value) {
    stream.value.getTracks().forEach((t) => t.stop())
    stream.value = null
  }
  cameraReady.value = false
}

async function switchCamera() {
  capturedBlob.value = null
  await startCamera(selectedDeviceId.value)
}

function takePhoto() {
  if (!videoRef.value || !canvasRef.value) return

  const video = videoRef.value
  const canvas = canvasRef.value

  canvas.width = video.videoWidth
  canvas.height = video.videoHeight

  const ctx = canvas.getContext('2d')
  if (!ctx) return
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height)

  canvas.toBlob(
    (blob) => {
      if (!blob) return
      capturedBlob.value = blob
      capturedPreviewUrl.value = URL.createObjectURL(blob)
    },
    'image/jpeg',
    0.92,
  )
}

function retake() {
  if (capturedPreviewUrl.value) URL.revokeObjectURL(capturedPreviewUrl.value)
  capturedBlob.value = null
  capturedPreviewUrl.value = ''
  uploadError.value = null
  uploadSuccess.value = false
}

async function uploadPhoto() {
  if (!capturedBlob.value) return

  uploading.value = true
  uploadError.value = null

  try {
    // Upload via HTTP not implemented — photos arrive via AMQP
    throw new Error('Upload via HTTP not implemented')
    uploadSuccess.value = true
    emit('uploaded')
  } catch (err: any) {
    uploadError.value = err?.response?.data?.message || 'Ошибка загрузки фото. Попробуйте ещё раз.'
  } finally {
    uploading.value = false
  }
}

// Cleanup preview URL on close
watch(isOpen, (val) => {
  if (!val && capturedPreviewUrl.value) {
    URL.revokeObjectURL(capturedPreviewUrl.value)
    capturedPreviewUrl.value = ''
  }
})
</script>
