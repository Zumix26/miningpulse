<template>
  <Modal v-if="isOpen" :full-screen-backdrop="true" @close="$emit('close')">
    <template #body>
      <div
        class="relative mx-4 w-full max-w-3xl rounded-2xl bg-white shadow-xl dark:bg-gray-900 flex flex-col max-h-[90vh]"
      >
        <div class="flex items-center justify-between border-b border-gray-200 px-8 py-6 dark:border-gray-700">
          <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
            {{ customer ? 'Редактировать клиента' : 'Создать клиента' }}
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
          <customer-form
            :customer="customer"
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
import CustomerForm from './CustomerForm.vue'
import type { Customer, CreateCustomerDto } from '@/types/customer.types'
import { useCustomers } from '@/composables/useCustomers'

interface Props {
  isOpen: boolean
  customer?: Customer
}

const props = defineProps<Props>()

const emit = defineEmits<{
  close: []
  success: []
}>()

const { createCustomer, updateCustomer } = useCustomers()

const handleSubmit = async (data: CreateCustomerDto) => {
  try {
    if (props.customer) {
      await updateCustomer(props.customer.id, data)
    } else {
      await createCustomer(data)
    }
    emit('success')
    emit('close')
  } catch (error) {
    console.error('Error saving customer:', error)
    alert('Ошибка при сохранении клиента')
  }
}
</script>
