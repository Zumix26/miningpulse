<template>
  <Modal v-if="isOpen" :full-screen-backdrop="true" @close="$emit('close')">
    <template #body>
      <div
        class="relative mx-4 w-full max-w-2xl rounded-2xl bg-white p-8 shadow-xl dark:bg-gray-900"
      >
        <div class="mb-6 flex items-center justify-between">
          <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ gateway ? 'Редактировать шлюз' : 'Создать шлюз' }}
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

        <gateway-form
          :gateway="gateway"
          :facility-id="facilityId"
          @submit="handleSubmit"
          @cancel="$emit('close')"
        />
      </div>
    </template>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/components/ui/Modal.vue'
import GatewayForm from './GatewayForm.vue'
import type { Gateway, CreateGatewayDto } from '@/types/gateway.types'
import { useGateways } from '@/composables/useGateways'

interface Props {
  isOpen: boolean
  gateway?: Gateway
  facilityId?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  close: []
  success: []
}>()

const { createGateway, updateGateway } = useGateways()

const handleSubmit = async (data: CreateGatewayDto) => {
  try {
    if (props.gateway) {
      await updateGateway(props.gateway.id, data)
    } else {
      await createGateway(data)
    }
    emit('success')
    emit('close')
  } catch (error) {
    console.error('Error saving gateway:', error)
    alert('Ошибка при сохранении шлюза')
  }
}
</script>
