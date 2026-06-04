<template>
  <admin-layout>
    <div class="space-y-6">

      <!-- Breadcrumb -->
      <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <router-link to="/customers" class="hover:text-brand-500">Клиенты</router-link>
        <span>/</span>
        <button @click="$router.back()" class="hover:text-brand-500">Назад</button>
        <span>/</span>
        <span class="text-gray-800 dark:text-white">{{ building?.name ?? '...' }}</span>
      </div>

      <!-- Building header -->
      <div class="rounded-xl bg-white shadow-sm dark:bg-gray-900">
        <div v-if="building">
          <!-- Название и адрес -->
          <div class="px-6 pt-6 pb-4">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ building.name }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ building.address }}</p>
          </div>

          <!-- Статистика -->
          <div class="grid grid-cols-2 divide-x divide-gray-100 border-t border-gray-100 sm:grid-cols-5 dark:divide-gray-700 dark:border-gray-700">
            <div class="flex flex-col items-center py-4">
              <span class="text-2xl font-bold text-gray-800 dark:text-white">{{ building.stats?.mouse_traps ?? 0 }}</span>
              <span class="mt-0.5 text-xs text-gray-400">Мышеловки</span>
            </div>
            <div class="flex flex-col items-center py-4">
              <span class="text-2xl font-bold text-gray-800 dark:text-white">{{ building.stats?.photo_traps ?? 0 }}</span>
              <span class="mt-0.5 text-xs text-gray-400">Фотоловушки</span>
            </div>
            <div class="flex flex-col items-center py-4">
              <span class="text-2xl font-bold text-gray-800 dark:text-white">{{ building.stats?.gateways ?? 0 }}</span>
              <span class="mt-0.5 text-xs text-gray-400">Шлюзы</span>
            </div>
            <div class="flex flex-col items-center py-4">
              <span class="text-2xl font-bold" :class="(building.stats?.total_catches ?? 0) > 0 ? 'text-error-500' : 'text-gray-800 dark:text-white'">
                {{ building.stats?.total_catches ?? 0 }}
              </span>
              <span class="mt-0.5 text-xs text-gray-400">Срабатываний</span>
            </div>
            <div class="flex flex-col items-center py-4">
              <span class="text-2xl font-bold" :class="(building.stats?.offline_count ?? 0) > 0 ? 'text-warning-500' : 'text-gray-800 dark:text-white'">
                {{ building.stats?.offline_count ?? 0 }}
              </span>
              <span class="mt-0.5 text-xs text-gray-400">Обслуживание</span>
            </div>
          </div>

          <!-- Алерты -->
          <div v-if="(building.stats?.total_catches ?? 0) > 0 || (building.stats?.offline_count ?? 0) > 0"
            class="flex flex-wrap gap-2 border-t border-gray-100 px-6 py-3 dark:border-gray-700">
            <div v-if="(building.stats?.total_catches ?? 0) > 0"
              class="flex items-center gap-2 rounded-lg bg-error-50 px-3 py-2 text-sm text-error-700 dark:bg-error-900/30 dark:text-error-400">
              <span class="h-2 w-2 rounded-full bg-error-500"></span>
              {{ building.stats!.total_catches }} ловушек сработали — требуется проверка
            </div>
            <div v-if="(building.stats?.offline_count ?? 0) > 0"
              class="flex items-center gap-2 rounded-lg bg-warning-50 px-3 py-2 text-sm text-warning-700 dark:bg-warning-900/30 dark:text-warning-400">
              <span class="h-2 w-2 rounded-full bg-warning-500"></span>
              {{ building.stats!.offline_count }} устройств offline — требуют обслуживания
            </div>
          </div>
        </div>
        <div v-else class="p-6 text-gray-400">Загрузка...</div>
      </div>

      <!-- Floor plans section -->
      <div class="rounded-xl bg-white shadow-sm dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Планы помещений</h2>
          <button
            @click="showUpload = !showUpload"
            class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600"
          >
            + Загрузить план
          </button>
        </div>

        <!-- Upload form -->
        <div v-if="showUpload" class="border-b border-gray-200 bg-gray-50 px-6 py-4 dark:border-gray-700 dark:bg-gray-800">
          <div class="flex items-end gap-4">
            <div class="flex-1">
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Название плана</label>
              <input
                v-model="newPlanName"
                placeholder="Например: 1 этаж"
                class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>
            <div class="flex-1">
              <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Файл (изображение или PDF)</label>
              <input
                type="file"
                accept="image/*,.pdf"
                @change="onFileChange"
                class="h-10 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              />
            </div>
            <button
              @click="handleUpload"
              :disabled="!newPlanName || !newFile || uploading"
              class="h-10 rounded-lg bg-brand-500 px-5 text-sm text-white disabled:opacity-50 hover:bg-brand-600"
            >
              {{ uploading ? 'Загрузка...' : 'Загрузить' }}
            </button>
            <button @click="showUpload = false" class="h-10 rounded-lg border border-gray-300 px-4 text-sm text-gray-600 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400">
              Отмена
            </button>
          </div>
        </div>

        <!-- Plans grid -->
        <div v-if="plansLoading" class="p-12 text-center text-gray-400">Загрузка...</div>
        <div v-else-if="!floorPlans?.length" class="p-12 text-center">
          <svg class="mx-auto mb-3 h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
          </svg>
          <p class="text-gray-500">Нет планов. Загрузите первый план здания.</p>
        </div>
        <div v-else class="grid grid-cols-2 gap-4 p-6 sm:grid-cols-3 lg:grid-cols-4">
          <div
            v-for="plan in (floorPlans ?? [])"
            :key="plan.id"
            @click="selectPlan(plan)"
            :class="[
              'group relative cursor-pointer overflow-hidden rounded-xl border-2 transition-all',
              selectedPlan?.id === plan.id
                ? 'border-brand-500 ring-2 ring-brand-500/20'
                : 'border-gray-200 hover:border-brand-300 dark:border-gray-700',
            ]"
          >
            <div class="aspect-video bg-gray-100 dark:bg-gray-800">
              <img
                :src="plan.image_url"
                :alt="plan.name"
                class="h-full w-full object-cover"
                @error="(e) => (e.target as HTMLImageElement).style.display = 'none'"
              />
            </div>
            <div class="flex items-center justify-between bg-white px-3 py-2 dark:bg-gray-900">
              <p class="truncate text-sm font-medium text-gray-800 dark:text-white">{{ plan.name }}</p>
              <button
                @click.stop="handleDeletePlan(plan.id)"
                class="hidden text-error-400 hover:text-error-600 group-hover:block"
                title="Удалить план"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </button>
            </div>
            <div
              v-if="selectedPlan?.id === plan.id"
              class="absolute right-2 top-2 rounded-full bg-brand-500 p-1"
            >
              <svg class="h-3 w-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Floor plan viewer -->
      <div v-if="selectedPlan" class="rounded-xl bg-white shadow-sm dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">{{ selectedPlan.name }}</h2>
            <p class="text-sm text-gray-500">Кликните на пустую область для размещения выбранного девайса</p>
          </div>
          <button @click="selectedPlan = null" class="text-sm text-gray-400 hover:text-gray-600">Закрыть</button>
        </div>
        <div class="p-4" style="height: 600px">
          <floor-plan-view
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
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import FloorPlanView from '@/components/pestcontrol/FloorPlanView.vue'
import { useFloorPlans } from '@/composables/useFloorPlans'
import { useTraps } from '@/composables/useTraps'
import { usePhotoTraps } from '@/composables/usePhotoTraps'
import { useGateways } from '@/composables/useGateways'
import { useBuildings } from '@/composables/useBuildings'
import type { FloorPlan } from '@/types/floor-plan.types'

const route = useRoute()
const buildingId = computed(() => route.params.id as string)

const { buildings, fetchBuildings } = useBuildings()
const { traps, fetchTraps } = useTraps()
const { photoTraps, fetchPhotoTraps } = usePhotoTraps()
const { gateways, fetchGateways } = useGateways()
const {
  floorPlans,
  devices: planDevices,
  loading: plansLoading,
  fetchByBuilding,
  fetchDevices,
  uploadPlan,
  deletePlan,
  placeDevice,
  removeDevice,
} = useFloorPlans()

const building = computed(() => buildings.value.find((b) => b.id === buildingId.value))
const selectedPlan = ref<FloorPlan | null>(null)
const showUpload = ref(false)
const newPlanName = ref('')
const newFile = ref<File | null>(null)
const uploading = ref(false)

const allDevices = computed(() => [
  ...traps.value.map((t) => ({ id: t.id, hardware_id: t.hardware_id, type: 'mouse_trap', floor_plan_id: null })),
  ...photoTraps.value.map((t) => ({ id: t.id, hardware_id: t.hardware_id, type: 'photo_trap', floor_plan_id: null })),
  ...gateways.value.map((g) => ({ id: g.id, hardware_id: g.hardware_id, type: 'gateway', floor_plan_id: null })),
])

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
    const plan = await uploadPlan(buildingId.value, newPlanName.value, newFile.value)
    newPlanName.value = ''
    newFile.value = null
    showUpload.value = false
    await selectPlan(plan)
  } finally {
    uploading.value = false
  }
}

const handleDeletePlan = async (id: string) => {
  if (!confirm('Удалить план? Размещение всех девайсов на нём будет сброшено.')) return
  await deletePlan(id)
  if (selectedPlan.value?.id === id) selectedPlan.value = null
}

const handlePlaceDevice = async (deviceId: string, x: number, y: number) => {
  if (!selectedPlan.value) return
  try {
    await placeDevice(deviceId, selectedPlan.value.id, x, y)
  } catch (e) {
    console.error('Ошибка размещения:', e)
    alert('Ошибка при размещении устройства')
  }
}

const handleRemoveDevice = async (deviceId: string) => {
  if (!selectedPlan.value) return
  try {
    await removeDevice(deviceId, selectedPlan.value.id)
  } catch (e) {
    console.error('Ошибка удаления с плана:', e)
  }
}

onMounted(async () => {
  await Promise.all([fetchBuildings(), fetchTraps(), fetchPhotoTraps(), fetchGateways()])
  await fetchByBuilding(buildingId.value)
})
</script>
