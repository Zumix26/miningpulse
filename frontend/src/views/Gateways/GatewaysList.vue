<template>
  <admin-layout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Шлюзы</h1>
      <button
        @click="openCreateModal"
        class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600"
      >
        Создать шлюз
      </button>
    </div>
    <component-card title="Список шлюзовы">
      <gateways-table
        :gateways="gateways"
        :facilities="facilities"
        :customers="customers"
        :loading="loading"
        @edit="handleEdit"
        @delete="handleDelete"
      />
    </component-card>

    <gateway-form-modal
      :is-open="showModal"
      :gateway="selectedGateway"
      @close="closeModal"
      @success="handleSuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import GatewaysTable from '@/components/pestcontrol/GatewaysTable.vue'
import GatewayFormModal from '@/components/pestcontrol/forms/GatewayFormModal.vue'
import { useGateways } from '@/composables/useGateways'
import { useFacilities } from '@/composables/useFacilities'
import { useCustomers } from '@/composables/useCustomers'
import type { Gateway } from '@/types/gateway.types'

const { gateways, loading, fetchGateways, deleteGateway } = useGateways()
const { facilities, fetchFacilities } = useFacilities()
const { customers, fetchCustomers } = useCustomers()

const showModal = ref(false)
const selectedGateway = ref<Gateway | undefined>(undefined)

const openCreateModal = () => {
  selectedGateway.value = undefined
  showModal.value = true
}

const handleEdit = (gateway: Gateway) => {
  selectedGateway.value = gateway
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  selectedGateway.value = undefined
}

const handleSuccess = () => {
  fetchGateways()
}

const handleDelete = async (gateway: Gateway) => {
  if (confirm(`Вы уверены, что хотите удалить шлюз "${gateway.name}"?`)) {
    try {
      await deleteGateway(gateway.id)
    } catch (error) {
      alert('Ошибка при удалении шлюза')
    }
  }
}

onMounted(() => {
  fetchGateways()
  fetchFacilities()
  fetchCustomers()
})
</script>
