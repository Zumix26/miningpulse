<template>
  <admin-layout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Ловушки</h1>
      <button
        @click="openCreateModal"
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
        :loading="loading"
        @edit="handleEdit"
        @delete="handleDelete"
        @trigger="handleTrigger"
      />
    </component-card>

    <trap-form-modal
      :is-open="showModal"
      :trap="selectedTrap"
      :gateways="gateways"
      @close="closeModal"
      @success="handleSuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import TrapsTable from '@/components/pestcontrol/TrapsTable.vue'
import TrapFormModal from '@/components/pestcontrol/forms/TrapFormModal.vue'
import { useTraps } from '@/composables/useTraps'
import { useGateways } from '@/composables/useGateways'
import { useFacilities } from '@/composables/useFacilities'
import { useCustomers } from '@/composables/useCustomers'
import { eventsService } from '@/services/events.service'
import type { Trap } from '@/types/trap.types'

const { traps, loading, fetchTraps, deleteTrap } = useTraps()
const { gateways, fetchGateways } = useGateways()
const { facilities, fetchFacilities } = useFacilities()
const { customers, fetchCustomers } = useCustomers()

const showModal = ref(false)
const selectedTrap = ref<Trap | undefined>(undefined)

const openCreateModal = () => {
  selectedTrap.value = undefined
  showModal.value = true
}

const handleEdit = (trap: Trap) => {
  selectedTrap.value = trap
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  selectedTrap.value = undefined
}

const handleSuccess = () => {
  fetchTraps()
}

const handleDelete = async (trap: Trap) => {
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
  fetchTraps()
  fetchGateways()
  fetchFacilities()
  fetchCustomers()
})
</script>
