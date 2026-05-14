<template>
  <Modal v-if="isOpen" :full-screen-backdrop="true" @close="$emit('close')">
    <template #body>
      <div
        class="relative mx-4 w-full max-w-3xl rounded-2xl bg-white shadow-xl dark:bg-gray-900 flex flex-col max-h-[90vh]"
      >
        <div class="flex items-center justify-between border-b border-gray-200 px-8 py-6 dark:border-gray-700">
          <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ facility ? 'Редактировать объект' : 'Создать объект' }}
          </h2>
          <button
            @click="$emit('close')"
            class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800"
          >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <div class="overflow-y-auto px-8 py-6">
          <facility-form
            :facility="facility"
            @submit="handleSubmit"
            @cancel="$emit('close')"
          />
        </div>
      </div>
    </template>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/components/ui/Modal.vue'
import FacilityForm from './FacilityForm.vue'
import type { Facility, CreateFacilityDto } from '@/types/facility.types'
import { useFacilities } from '@/composables/useFacilities'

interface Props {
  isOpen: boolean
  facility?: Facility
}

const props = defineProps<Props>()

const emit = defineEmits<{
  close: []
  success: []
}>()

const { createFacility, updateFacility } = useFacilities()

const handleSubmit = async (data: CreateFacilityDto) => {
  try {
    if (props.facility) {
      await updateFacility(props.facility.id, data)
    } else {
      await createFacility(data)
    }
    emit('success')
    emit('close')
  } catch (error) {
    console.error('Error saving facility:', error)
    alert('Ошибка при сохранении объекта')
  }
}
</script>
