<template>
  <admin-layout>
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Устройства</h1>
    </div>

    <Tabs v-model="activeTab" :tabs="tabs">
      <!-- Gateways Tab -->
      <div v-if="activeTab === 'gateways'">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Шлюзы</h2>
          <button @click="openCreateGatewayModal" class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600">
            Создать шлюз
          </button>
        </div>
        <component-card title="Список шлюзов">
          <gateways-table
            :gateways="gateways"
            :buildings="buildings"
            :loading="gatewaysLoading"
            @edit="handleEditGateway"
            @delete="handleDeleteGateway"
          />
        </component-card>
      </div>

      <!-- Traps Tab -->
      <div v-if="activeTab === 'traps'">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Ловушки</h2>
          <button @click="openCreateTrapModal" class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600">
            Создать ловушку
          </button>
        </div>
        <component-card title="Список ловушек">
          <traps-table
            :traps="allTraps"
            :loading="trapsLoading || photoTrapsLoading"
            @delete="handleDeleteAnyTrap"
            @view-photos="handleViewPhotos"
            @view-events="handleViewEvents"
          />
        </component-card>
      </div>
    </Tabs>

    <gateway-form-modal
      :is-open="showGatewayModal"
      :gateway="selectedGateway"
      @close="closeGatewayModal"
      @success="handleGatewaySuccess"
    />

    <trap-form-modal
      :is-open="showTrapModal"
      :trap="selectedTrap"
      :gateways="gateways"
      @close="closeTrapModal"
      @success="handleTrapSuccess"
    />

    <!-- Mouse trap events modal -->
    <div
      v-if="showEventsModal"
      class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4 pt-16"
      @click.self="closeEventsModal"
    >
      <div class="w-full max-w-3xl rounded-xl bg-white shadow-2xl dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Статистика срабатываний</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ selectedMouseTrapId }}</p>
          </div>
          <button
            @click="closeEventsModal"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="p-6">
          <insect-count-chart
            :stats="rodentCatchStats"
            :loading="eventsStatsLoading"
            series-label="Срабатываний"
            total-label="Всего срабатываний"
            tooltip-suffix="раз"
            empty-text="Срабатываний пока не было"
            color="#f59e0b"
          />
        </div>
      </div>
    </div>

    <!-- Photos modal -->
    <div
      v-if="showPhotosModal"
      class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4 pt-16"
      @click.self="closePhotosModal"
    >
      <div class="w-full max-w-5xl rounded-xl bg-white shadow-2xl dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
              Фото ловушки
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ selectedPhotoTrapId }}</p>
          </div>
          <button
            @click="closePhotosModal"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="p-6">
          <div class="mb-6 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <h3 class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-300">
              Количество насекомых по дням
            </h3>
            <insect-count-chart :stats="insectStats" :loading="statsLoading" />
          </div>
          <trap-snapshots-gallery :photos="trapSnapshots" :loading="photosLoading" />
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import Tabs, { type Tab } from '@/components/ui/Tabs.vue'
import GatewaysTable from '@/components/pestcontrol/GatewaysTable.vue'
import TrapsTable from '@/components/pestcontrol/TrapsTable.vue'
import TrapSnapshotsGallery from '@/components/pestcontrol/TrapSnapshotsGallery.vue'
import InsectCountChart from '@/components/pestcontrol/InsectCountChart.vue'
import GatewayFormModal from '@/components/pestcontrol/forms/GatewayFormModal.vue'
import TrapFormModal from '@/components/pestcontrol/forms/TrapFormModal.vue'
import { useGateways } from '@/composables/useGateways'
import { useTraps } from '@/composables/useTraps'
import { usePhotoTraps } from '@/composables/usePhotoTraps'
import { useBuildings } from '@/composables/useBuildings'
import { trapSnapshotsService } from '@/services/trap-snapshots.service'
import type { Gateway } from '@/types/gateway.types'
import type { Trap } from '@/types/trap.types'
import type { PhotoTrap } from '@/types/photo-trap.types'
import type { InsectCountStat, RodentCatchStat, TrapSnapshot } from '@/types/trap-snapshot.types'
import PlugInIcon from '@/icons/PlugInIcon.vue'
import BoxCubeIcon from '@/icons/BoxCubeIcon.vue'

type AnyTrap = Trap | PhotoTrap

const { gateways, loading: gatewaysLoading, fetchGateways, deleteGateway } = useGateways()
const { traps, loading: trapsLoading, fetchTraps, deleteTrap } = useTraps()
const { photoTraps, loading: photoTrapsLoading, fetchPhotoTraps, deletePhotoTrap } = usePhotoTraps()
const { buildings, fetchBuildings } = useBuildings()

const activeTab = ref('gateways')
const showGatewayModal = ref(false)
const showTrapModal = ref(false)
const selectedGateway = ref<Gateway | undefined>(undefined)
const selectedTrap = ref<Trap | undefined>(undefined)

const showPhotosModal = ref(false)
const selectedPhotoTrapId = ref('')
const trapSnapshots = ref<TrapSnapshot[]>([])
const insectStats = ref<InsectCountStat[]>([])
const photosLoading = ref(false)
const statsLoading = ref(false)

const showEventsModal = ref(false)
const selectedMouseTrapId = ref('')
const rodentCatchStats = ref<RodentCatchStat[]>([])
const eventsStatsLoading = ref(false)

const allTraps = computed<AnyTrap[]>(() => [
  ...traps.value.map((t) => ({ ...t, device_type: 'mouse_trap' as const })),
  ...photoTraps.value,
])

const tabs = computed<Tab[]>(() => [
  { id: 'gateways', label: 'Шлюзы', icon: PlugInIcon, badge: gateways.value.length },
  { id: 'traps', label: 'Ловушки', icon: BoxCubeIcon, badge: allTraps.value.length },
])

const openCreateGatewayModal = () => { selectedGateway.value = undefined; showGatewayModal.value = true }
const handleEditGateway = (gateway: Gateway) => { selectedGateway.value = gateway; showGatewayModal.value = true }
const closeGatewayModal = () => { showGatewayModal.value = false; selectedGateway.value = undefined }
const handleGatewaySuccess = () => fetchGateways()

const handleDeleteGateway = async (gateway: Gateway) => {
  if (confirm(`Удалить шлюз "${gateway.hardware_id}"?`)) {
    await deleteGateway(gateway.id)
  }
}

const openCreateTrapModal = () => { selectedTrap.value = undefined; showTrapModal.value = true }
const closeTrapModal = () => { showTrapModal.value = false; selectedTrap.value = undefined }
const handleTrapSuccess = () => { fetchTraps(); fetchPhotoTraps() }

const handleViewPhotos = async (trap: AnyTrap) => {
  selectedPhotoTrapId.value = trap.hardware_id
  trapSnapshots.value = []
  insectStats.value = []
  showPhotosModal.value = true
  photosLoading.value = true
  statsLoading.value = true
  const [snapshots, stats] = await Promise.allSettled([
    trapSnapshotsService.getByTrapId(trap.id),
    trapSnapshotsService.getInsectStats(trap.id),
  ])
  photosLoading.value = false
  statsLoading.value = false
  if (snapshots.status === 'fulfilled') trapSnapshots.value = snapshots.value
  if (stats.status === 'fulfilled') insectStats.value = stats.value
}

const closePhotosModal = () => {
  showPhotosModal.value = false
  trapSnapshots.value = []
}

const handleViewEvents = async (trap: AnyTrap) => {
  selectedMouseTrapId.value = trap.hardware_id
  rodentCatchStats.value = []
  showEventsModal.value = true
  eventsStatsLoading.value = true
  try {
    rodentCatchStats.value = await trapSnapshotsService.getRodentCatchStats(trap.id)
  } finally {
    eventsStatsLoading.value = false
  }
}

const closeEventsModal = () => {
  showEventsModal.value = false
  rodentCatchStats.value = []
}

const handleDeleteAnyTrap = async (trap: AnyTrap) => {
  if (!confirm(`Удалить ловушку "${trap.hardware_id}"?`)) return
  if (trap.device_type === 'photo_trap') {
    await deletePhotoTrap(trap.id)
  } else {
    await deleteTrap(trap.id)
  }
}

onMounted(() => {
  fetchGateways()
  fetchTraps()
  fetchPhotoTraps()
  fetchBuildings()
})
</script>