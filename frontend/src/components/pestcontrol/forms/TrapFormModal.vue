<template>
  <Modal v-if="isOpen" :full-screen-backdrop="true" @close="$emit('close')">
    <template #body>
      <div class="relative mx-4 w-full max-w-2xl rounded-2xl bg-white p-8 shadow-xl dark:bg-gray-900">
        <div class="mb-6 flex items-center justify-between">
          <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ trap ? 'Редактировать ловушку' : 'Создать ловушку' }}
          </h2>
          <button
            @click="$emit('close')"
            class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800"
          >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <trap-form
          :trap="trap"
          @submit="handleSubmit"
          @cancel="$emit('close')"
        />
      </div>
    </template>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/components/ui/Modal.vue'
import TrapForm from './TrapForm.vue'
import type { Trap, CreateTrapDto } from '@/types/trap.types'
import { useTraps } from '@/composables/useTraps'
import { usePhotoTraps } from '@/composables/usePhotoTraps'

interface Props {
  isOpen: boolean
  trap?: Trap
}

const props = defineProps<Props>()

const emit = defineEmits<{
  close: []
  success: []
}>()

const { createTrap } = useTraps()
const { createPhotoTrap } = usePhotoTraps()

const handleSubmit = async (data: CreateTrapDto) => {
  try {
    if (data.device_type === 'photo_trap') {
      await createPhotoTrap({ hardware_id: data.hardware_id })
    } else {
      await createTrap(data)
    }
    emit('success')
    emit('close')
  } catch (error) {
    console.error('Error saving trap:', error)
    alert('Ошибка при сохранении ловушки')
  }
}
</script>