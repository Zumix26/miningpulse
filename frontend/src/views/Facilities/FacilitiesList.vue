<template>
  <admin-layout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Объекты</h1>
      <button
        @click="openCreateModal"
        class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600"
      >
        Создать объект
      </button>
    </div>
    <component-card title="Список объектовDAVAIKAWAI">
      <facilities-table
        :facilities="facilities"
        :gateways="gateways"
        :traps="traps"
        :loading="loading"
        @edit="handleEdit"
        @delete="handleDelete"
      />
    </component-card>

    <facility-form-modal
      :is-open="showModal"
      :facility="selectedFacility"
      @close="closeModal"
      @success="handleSuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import FacilitiesTable from '@/components/pestcontrol/FacilitiesTable.vue'
import FacilityFormModal from '@/components/pestcontrol/forms/FacilityFormModal.vue'
import { useFacilities } from '@/composables/useFacilities'
import { useGateways } from '@/composables/useGateways'
import { useTraps } from '@/composables/useTraps'
import type { Facility } from '@/types/facility.types'

const { facilities, loading, fetchFacilities, deleteFacility } = useFacilities()
const { gateways, fetchGateways } = useGateways()
const { traps, fetchTraps } = useTraps()

const showModal = ref(false)
const selectedFacility = ref<Facility | undefined>(undefined)

const openCreateModal = () => {
  selectedFacility.value = undefined
  showModal.value = true
}

const handleEdit = (facility: Facility) => {
  selectedFacility.value = facility
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  selectedFacility.value = undefined
}

const handleSuccess = () => {
  fetchFacilities()
}

const handleDelete = async (facility: Facility) => {
  if (confirm(`Вы уверены, что хотите удалить объект "${facility.name}"?`)) {
    try {
      await deleteFacility(facility.id)
    } catch (error) {
      alert('Ошибка при удалении объекта')
    }
  }
}

onMounted(() => {
  fetchFacilities()
  fetchGateways()
  fetchTraps()
})
</script>
