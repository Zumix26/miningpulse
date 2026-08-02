<template>
  <Modal v-if="isOpen" :full-screen-backdrop="true" @close="handleClose">
    <template #body>
      <div
        class="relative mx-4 w-full max-w-2xl rounded-2xl bg-white p-8 shadow-xl dark:bg-gray-900"
      >
        <div class="mb-6 flex items-center justify-between">
          <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ createdSecret ? 'Шлюз создан' : (gateway ? 'Редактировать шлюз' : 'Создать шлюз') }}
          </h2>
          <button
            @click="handleClose"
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

        <!-- Секрет шлюза показывается один раз сразу после создания -->
        <div v-if="createdSecret" class="space-y-4">
          <div class="rounded-lg bg-warning-50 p-4 text-sm text-warning-700 dark:bg-warning-900/20 dark:text-warning-400">
            Сохраните секрет шлюза сейчас — повторно он показан не будет.
          </div>
          <div class="flex items-center gap-2 rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
            <code class="flex-1 overflow-x-auto whitespace-nowrap text-sm text-gray-800 dark:text-white">{{ createdSecret }}</code>
            <button
              @click="copySecret"
              class="shrink-0 rounded-lg bg-brand-500 px-3 py-1.5 text-xs text-white hover:bg-brand-600"
            >
              {{ copied ? 'Скопировано!' : 'Копировать' }}
            </button>
          </div>
          <button
            @click="handleClose"
            class="w-full rounded-lg bg-brand-500 px-4 py-2.5 text-white hover:bg-brand-600"
          >
            Готово
          </button>
        </div>

        <gateway-form
          v-else
          :gateway="gateway"
          @submit="handleSubmit"
          @cancel="$emit('close')"
        />
      </div>
    </template>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import Modal from '@/components/ui/Modal.vue'
import GatewayForm from './GatewayForm.vue'
import type { Gateway, CreateGatewayDto } from '@/types/gateway.types'
import { useGateways } from '@/composables/useGateways'

interface Props {
  isOpen: boolean
  gateway?: Gateway
}

const props = defineProps<Props>()

const emit = defineEmits<{
  close: []
  success: []
}>()

const { createGateway, updateGateway } = useGateways()

const createdSecret = ref<string | null>(null)
const copied = ref(false)

const handleSubmit = async (data: CreateGatewayDto) => {
  try {
    if (props.gateway) {
      await updateGateway(props.gateway.id, data)
      emit('success')
      emit('close')
    } else {
      const created = await createGateway(data)
      emit('success')
      if (created.secret) {
        // Показываем секрет один раз вместо немедленного закрытия модалки
        createdSecret.value = created.secret
      } else {
        emit('close')
      }
    }
  } catch (error) {
    console.error('Error saving gateway:', error)
    alert('Ошибка при сохранении шлюза')
  }
}

const copySecret = async () => {
  if (!createdSecret.value) return
  try {
    await navigator.clipboard.writeText(createdSecret.value)
    copied.value = true
    setTimeout(() => (copied.value = false), 2000)
  } catch {
    // clipboard API может быть недоступен — молча игнорируем
  }
}

const handleClose = () => {
  createdSecret.value = null
  emit('close')
}
</script>
