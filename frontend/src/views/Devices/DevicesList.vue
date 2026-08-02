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
            :facilities="facilities"
            :loading="gatewaysLoading"
            @edit="handleEditGateway"
            @delete="handleDeleteGateway"
          />
        </component-card>
      </div>

      <!-- Rack Sensor Nodes Tab -->
      <div v-if="activeTab === 'rack-sensor-nodes'">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Узлы датчиков</h2>
          <button @click="openCreateNodeModal" class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600">
            Создать узел
          </button>
        </div>
        <component-card title="Список узлов датчиков">
          <rack-sensor-nodes-table
            :nodes="nodes"
            :loading="nodesLoading"
            @delete="handleDeleteNode"
            @view-incidents="handleViewIncidents"
          />
        </component-card>
      </div>

      <!-- Vision Nodes Tab -->
      <div v-if="activeTab === 'vision-nodes'">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Узлы видеофиксации</h2>
          <button @click="openCreateVisionNodeModal" class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600">
            Создать узел
          </button>
        </div>
        <component-card title="Список узлов видеофиксации">
          <vision-nodes-table
            :nodes="visionNodes"
            :loading="visionNodesLoading"
            @delete="handleDeleteVisionNode"
            @view-captures="handleViewCaptures"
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

    <rack-sensor-node-form-modal
      :is-open="showNodeModal"
      @close="closeNodeModal"
      @success="handleNodeSuccess"
    />

    <!-- Create vision node modal (простая форма, без отдельного файла) -->
    <div
      v-if="showVisionNodeModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
      @click.self="closeCreateVisionNodeModal"
    >
      <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl dark:bg-gray-800">
        <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Создать узел видеофиксации</h2>
        <form @submit.prevent="handleCreateVisionNode" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">ID устройства *</label>
            <input
              v-model="newVisionNodeHardwareId"
              required
              placeholder="Например: VN-001-ABC123"
              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
          </div>
          <div class="flex gap-3 pt-2">
            <button type="submit" :disabled="!newVisionNodeHardwareId.trim()" class="flex-1 rounded-lg bg-brand-500 py-2 text-sm text-white hover:bg-brand-600 disabled:opacity-50">
              Создать
            </button>
            <button type="button" @click="closeCreateVisionNodeModal" class="flex-1 rounded-lg border border-gray-300 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">
              Отмена
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Incidents modal -->
    <div
      v-if="showIncidentsModal"
      class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4 pt-16"
      @click.self="closeIncidentsModal"
    >
      <div class="w-full max-w-3xl rounded-xl bg-white shadow-2xl dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Статистика инцидентов</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ selectedNodeHardwareId }}</p>
          </div>
          <button
            @click="closeIncidentsModal"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
          >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="p-6">
          <incident-events-table :events="nodeIncidents" :loading="incidentsLoading" />
        </div>
      </div>
    </div>

    <!-- Captures modal -->
    <div
      v-if="showCapturesModal"
      class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4 pt-16"
      @click.self="closeCapturesModal"
    >
      <div class="w-full max-w-5xl rounded-xl bg-white shadow-2xl dark:bg-gray-900">
        <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
          <div>
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
              Снимки узла видеофиксации
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ selectedVisionNodeHardwareId }}</p>
          </div>
          <button
            @click="closeCapturesModal"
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
              Уверенность обнаружения по времени
            </h3>
            <detection-confidence-chart :captures="visionCaptures" :loading="capturesLoading" />
          </div>
          <vision-captures-gallery :captures="visionCaptures" :loading="capturesLoading" />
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
import GatewaysTable from '@/components/miningfarm/GatewaysTable.vue'
import RackSensorNodesTable from '@/components/miningfarm/RackSensorNodesTable.vue'
import VisionNodesTable from '@/components/miningfarm/VisionNodesTable.vue'
import VisionCapturesGallery from '@/components/miningfarm/VisionCapturesGallery.vue'
import DetectionConfidenceChart from '@/components/miningfarm/DetectionConfidenceChart.vue'
import IncidentEventsTable from '@/components/miningfarm/IncidentEventsTable.vue'
import GatewayFormModal from '@/components/miningfarm/forms/GatewayFormModal.vue'
import RackSensorNodeFormModal from '@/components/miningfarm/forms/RackSensorNodeFormModal.vue'
import { useGateways } from '@/composables/useGateways'
import { useRackSensorNodes } from '@/composables/useRackSensorNodes'
import { useVisionNodes } from '@/composables/useVisionNodes'
import { useFacilities } from '@/composables/useFacilities'
import { useIncidentEvents } from '@/composables/useIncidentEvents'
import { visionCapturesService } from '@/services/vision-captures.service'
import type { Gateway } from '@/types/gateway.types'
import type { RackSensorNode } from '@/types/rack-sensor-node.types'
import type { VisionNode } from '@/types/vision-node.types'
import type { VisionCapture } from '@/types/vision-capture.types'
import PlugInIcon from '@/icons/PlugInIcon.vue'
import BoxCubeIcon from '@/icons/BoxCubeIcon.vue'

const { gateways, loading: gatewaysLoading, fetchGateways, deleteGateway } = useGateways()
const { nodes, loading: nodesLoading, fetchNodes, deleteNode } = useRackSensorNodes()
const { visionNodes, loading: visionNodesLoading, fetchVisionNodes, createVisionNode, deleteVisionNode } = useVisionNodes()
const { facilities, fetchFacilities } = useFacilities()
const { events: nodeIncidents, loading: incidentsLoading, fetchEventsBySensorNodeId } = useIncidentEvents()

const activeTab = ref('gateways')
const showGatewayModal = ref(false)
const showNodeModal = ref(false)
const selectedGateway = ref<Gateway | undefined>(undefined)

const showVisionNodeModal = ref(false)
const newVisionNodeHardwareId = ref('')

const showCapturesModal = ref(false)
const selectedVisionNodeHardwareId = ref('')
const visionCaptures = ref<VisionCapture[]>([])
const capturesLoading = ref(false)

const showIncidentsModal = ref(false)
const selectedNodeHardwareId = ref('')

const tabs = computed<Tab[]>(() => [
  { id: 'gateways', label: 'Шлюзы', icon: PlugInIcon, badge: gateways.value.length },
  { id: 'rack-sensor-nodes', label: 'Узлы датчиков', icon: BoxCubeIcon, badge: nodes.value.length },
  { id: 'vision-nodes', label: 'Узлы видеофиксации', icon: BoxCubeIcon, badge: visionNodes.value.length },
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

const openCreateNodeModal = () => { showNodeModal.value = true }
const closeNodeModal = () => { showNodeModal.value = false }
const handleNodeSuccess = () => fetchNodes()

const handleDeleteNode = async (node: RackSensorNode) => {
  if (!confirm(`Удалить узел "${node.hardware_id}"?`)) return
  await deleteNode(node.id)
}

const openCreateVisionNodeModal = () => { newVisionNodeHardwareId.value = ''; showVisionNodeModal.value = true }
const closeCreateVisionNodeModal = () => { showVisionNodeModal.value = false }
const handleCreateVisionNode = async () => {
  if (!newVisionNodeHardwareId.value.trim()) return
  try {
    await createVisionNode({ hardware_id: newVisionNodeHardwareId.value.trim() })
    showVisionNodeModal.value = false
  } catch (error) {
    console.error('Error creating vision node:', error)
    alert('Ошибка при создании узла видеофиксации')
  }
}

const handleDeleteVisionNode = async (node: VisionNode) => {
  if (!confirm(`Удалить узел "${node.hardware_id}"?`)) return
  await deleteVisionNode(node.id)
}

const handleViewCaptures = async (node: VisionNode) => {
  selectedVisionNodeHardwareId.value = node.hardware_id
  visionCaptures.value = []
  showCapturesModal.value = true
  capturesLoading.value = true
  try {
    visionCaptures.value = await visionCapturesService.getByVisionNodeId(node.id)
  } finally {
    capturesLoading.value = false
  }
}

const closeCapturesModal = () => {
  showCapturesModal.value = false
  visionCaptures.value = []
}

const handleViewIncidents = async (node: RackSensorNode) => {
  selectedNodeHardwareId.value = node.hardware_id
  showIncidentsModal.value = true
  await fetchEventsBySensorNodeId(node.id)
}

const closeIncidentsModal = () => {
  showIncidentsModal.value = false
}

onMounted(() => {
  fetchGateways()
  fetchNodes()
  fetchVisionNodes()
  fetchFacilities()
})
</script>
