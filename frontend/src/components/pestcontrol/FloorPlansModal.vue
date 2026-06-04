<template>
  <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4 pt-8" @click.self="$emit('close')">
    <div class="w-full max-w-6xl rounded-xl bg-white shadow-2xl dark:bg-gray-900" style="min-height: 600px">

      <!-- Header -->
      <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
        <div>
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Планы здания</h2>
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ buildingName }}</p>
        </div>
        <button @click="$emit('close')" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <div class="flex h-full" style="min-height: 540px">

        <!-- Left: plan list -->
        <div class="w-64 shrink-0 border-r border-gray-200 dark:border-gray-700">
          <div class="p-3">
            <!-- Upload form -->
            <div v-if="!showUpload" class="mb-3">
              <button
                @click="showUpload = true"
                class="w-full rounded-lg border-2 border-dashed border-gray-300 py-2 text-sm text-gray-500 hover:border-brand-400 hover:text-brand-500 dark:border-gray-700"
              >
                + Загрузить план
              </button>
            </div>
            <div v-else class="mb-3 rounded-lg border border-gray-200 p-3 dark:border-gray-700">
              <p class="mb-2 text-xs font-medium text-gray-700 dark:text-gray-300">Новый план</p>
              <input
                v-model="newPlanName"
                placeholder="Название (напр. 1 этаж)"
                class="mb-2 w-full rounded border border-gray-300 px-2 py-1.5 text-xs dark:border-gray-600 dark:bg-gray-800 dark:text-white"
              />
              <input
                type="file"
                accept="image/*,.pdf"
                @change="onFileChange"
                class="mb-2 w-full text-xs text-gray-500"
              />
              <div class="flex gap-2">
                <button
                  @click="handleUpload"
                  :disabled="!newPlanName || !newFile || uploading"
                  class="flex-1 rounded bg-brand-500 py-1 text-xs text-white disabled:opacity-50"
                >
                  {{ uploading ? '...' : 'Загрузить' }}
                </button>
                <button @click="showUpload = false" class="flex-1 rounded border border-gray-300 py-1 text-xs text-gray-600">
                  Отмена
                </button>
              </div>
            </div>

            <!-- Plan list -->
            <p v-if="loading" class="text-xs text-gray-400">Загрузка...</p>
            <p v-else-if="floorPlans.length === 0" class="text-xs text-gray-400 italic">Нет планов</p>
            <div
              v-for="plan in floorPlans"
              :key="plan.id"
              @click="selectPlan(plan)"
              :class="[
                'group mb-1 flex cursor-pointer items-center justify-between rounded-lg px-2 py-2 text-sm transition-colors',
                selectedPlan?.id === plan.id
                  ? 'bg-brand-50 text-brand-700 dark:bg-brand-900/20 dark:text-brand-400'
                  : 'hover:bg-gray-50 dark:hover:bg-gray-800',
              ]"
            >
              <span class="truncate text-xs font-medium">{{ plan.name }}</span>
              <button
                @click.stop="handleDelete(plan.id)"
                class="hidden text-error-400 hover:text-error-600 group-hover:block"
              >
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Right: floor plan view -->
        <div class="flex-1 p-4">
          <div v-if="!selectedPlan" class="flex h-full items-center justify-center text-gray-400">
            <div class="text-center">
              <svg class="mx-auto mb-2 h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
              </svg>
              <p class="text-sm">Выберите план слева</p>
            </div>
          </div>

          <floor-plan-view
            v-else
            :image-url="selectedPlan.image_url"
            :placed-devices="planDevices"
            :all-devices="allDevices"
            @place-device="handlePlaceDevice"
            @remove-device="handleRemoveDevice"
            class="h-full"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import FloorPlanView from './FloorPlanView.vue'
import { useFloorPlans } from '@/composables/useFloorPlans'
import type { FloorPlan } from '@/types/floor-plan.types'

interface AnyDevice {
  id: string
  hardware_id: string
  type?: string
  device_type?: string
  floor_plan_id?: string | null
}

interface Props {
  buildingId: string
  buildingName: string
  allDevices: AnyDevice[]
}

const props = defineProps<Props>()
const emit = defineEmits<{ close: [] }>()

const { floorPlans, devices: planDevices, loading, fetchByBuilding, fetchDevices, uploadPlan, deletePlan, placeDevice, removeDevice } = useFloorPlans()

const selectedPlan = ref<FloorPlan | null>(null)
const showUpload = ref(false)
const newPlanName = ref('')
const newFile = ref<File | null>(null)
const uploading = ref(false)

watch(() => props.buildingId, () => fetchByBuilding(props.buildingId), { immediate: true })

const allDevices = computed(() =>
  props.allDevices.map((d) => ({
    id: d.id,
    hardware_id: d.hardware_id,
    type: d.type ?? d.device_type ?? 'mouse_trap',
    floor_plan_id: d.floor_plan_id ?? null,
  })),
)

const selectPlan = async (plan: FloorPlan) => {
  selectedPlan.value = plan
  await fetchDevices(plan.id)
}

const onFileChange = (e: Event) => {
  const input = e.target as HTMLInputElement
  newFile.value = input.files?.[0] ?? null
}

const handleUpload = async () => {
  if (!newPlanName.value || !newFile.value) return
  uploading.value = true
  try {
    const plan = await uploadPlan(props.buildingId, newPlanName.value, newFile.value)
    showUpload.value = false
    newPlanName.value = ''
    newFile.value = null
    await selectPlan(plan)
  } finally {
    uploading.value = false
  }
}

const handleDelete = async (id: string) => {
  if (!confirm('Удалить план? Все размещения девайсов будут сброшены.')) return
  await deletePlan(id)
  if (selectedPlan.value?.id === id) selectedPlan.value = null
}

const handlePlaceDevice = async (deviceId: string, x: number, y: number) => {
  if (!selectedPlan.value) return
  await placeDevice(deviceId, selectedPlan.value.id, x, y)
}

const handleRemoveDevice = async (deviceId: string) => {
  if (!selectedPlan.value) return
  await removeDevice(deviceId, selectedPlan.value.id)
}
</script>