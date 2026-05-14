<template>
  <admin-layout>
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Устройства</h1>
    </div>

    <!-- Tabs -->
    <Tabs v-model="activeTab" :tabs="tabs">
      <!-- Gateways Tab -->
      <div v-if="activeTab === 'gateways'">
        <div class="mb-4 flex items-center justify-between">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Шлюзы</h2>
          <button
            @click="openCreateGatewayModal"
            class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600"
          >
            Создать шлюз
          </button>
        </div>
        <component-card title="Список шлюзов">
          <gateways-table
            :gateways="gateways"
            :facilities="facilities"
            :customers="customers"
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
          <button
            @click="openCreateTrapModal"
            class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600"
          >
            Создать ловушку
          </button>
        </div>
        <component-card title="Список ловушек">
          <traps-table
            :traps="traps"
            :gateways="gateways"
            :facilities="facilities"
            :customers="customers"
            :loading="trapsLoading"
            @edit="handleEditTrap"
            @delete="handleDeleteTrap"
            @trigger="handleTrigger"
          />
        </component-card>
      </div>
    </Tabs>

    <!-- Gateway Form Modal -->
    <gateway-form-modal
      :is-open="showGatewayModal"
      :gateway="selectedGateway"
      @close="closeGatewayModal"
      @success="handleGatewaySuccess"
    />

    <!-- Trap Form Modal -->
    <trap-form-modal
      :is-open="showTrapModal"
      :trap="selectedTrap"
      :gateways="gateways"
      @close="closeTrapModal"
      @success="handleTrapSuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import Tabs, { type Tab } from '@/components/ui/Tabs.vue'
import GatewaysTable from '@/components/pestcontrol/GatewaysTable.vue'
import TrapsTable from '@/components/pestcontrol/TrapsTable.vue'
import GatewayFormModal from '@/components/pestcontrol/forms/GatewayFormModal.vue'
import TrapFormModal from '@/components/pestcontrol/forms/TrapFormModal.vue'
import { useGateways } from '@/composables/useGateways'
import { useTraps } from '@/composables/useTraps'
import { useFacilities } from '@/composables/useFacilities'
import { useCustomers } from '@/composables/useCustomers'
import { eventsService } from '@/services/events.service'
import type { Gateway } from '@/types/gateway.types'
import type { Trap } from '@/types/trap.types'
import PlugInIcon from '@/icons/PlugInIcon.vue'
import BoxCubeIcon from '@/icons/BoxCubeIcon.vue'

const { gateways, loading: gatewaysLoading, fetchGateways, deleteGateway } = useGateways()
const { traps, loading: trapsLoading, fetchTraps, deleteTrap } = useTraps()
const { facilities, fetchFacilities } = useFacilities()
const { customers, fetchCustomers } = useCustomers()

const activeTab = ref('gateways')
const showGatewayModal = ref(false)
const showTrapModal = ref(false)
const selectedGateway = ref<Gateway | undefined>(undefined)
const selectedTrap = ref<Trap | undefined>(undefined)

const tabs = computed<Tab[]>(() => [
  {
    id: 'gateways',
    label: 'Шлюзы',
    icon: PlugInIcon,
    badge: gateways.value.length,
  },
  {
    id: 'traps',
    label: 'Ловушки',
    icon: BoxCubeIcon,
    badge: traps.value.length,
  },
])

// Gateway handlers
const openCreateGatewayModal = () => {
  selectedGateway.value = undefined
  showGatewayModal.value = true
}

const handleEditGateway = (gateway: Gateway) => {
  selectedGateway.value = gateway
  showGatewayModal.value = true
}

const closeGatewayModal = () => {
  showGatewayModal.value = false
  selectedGateway.value = undefined
}

const handleGatewaySuccess = () => {
  fetchGateways()
}

const handleDeleteGateway = async (gateway: Gateway) => {
  if (confirm(`Вы уверены, что хотите удалить шлюз "${gateway.name}"?`)) {
    try {
      await deleteGateway(gateway.id)
    } catch (error) {
      alert('Ошибка при удалении шлюза')
    }
  }
}

// Trap handlers
const openCreateTrapModal = () => {
  selectedTrap.value = undefined
  showTrapModal.value = true
}

const handleEditTrap = (trap: Trap) => {
  selectedTrap.value = trap
  showTrapModal.value = true
}

const closeTrapModal = () => {
  showTrapModal.value = false
  selectedTrap.value = undefined
}

const handleTrapSuccess = () => {
  fetchTraps()
}

const handleDeleteTrap = async (trap: Trap) => {
  if (confirm(`Вы уверены, что хотите удалить ловушку "${trap.name}"?`)) {
    try {
      await deleteTrap(trap.id)
    } catch (error) {
      alert('Ошибка при удалении ловушки')
    }
  }
}

const handleTrigger = async (trap: Trap) => {
  try {
    await eventsService.triggerTest(trap.id ?? '')
    // Уведомление придет автоматически через WebSocket
    await fetchTraps() // Refresh to show updated catch count
  } catch (error) {
    console.error('Error triggering test event:', error)
    alert('Ошибка при создании тестового события')
  }
}

onMounted(() => {
  fetchGateways()
  fetchTraps()
  fetchFacilities()
  fetchCustomers()
})
</script>
