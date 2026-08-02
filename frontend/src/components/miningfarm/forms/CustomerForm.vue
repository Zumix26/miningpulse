<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">

    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Название клиента *
      </label>
      <input
        v-model="formData.name"
        type="text"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Введите название клиента"
      />
      <p v-if="errors.name" class="mt-1 text-sm text-error-500">{{ errors.name }}</p>
    </div>

    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Email *
      </label>
      <input
        v-model="formData.email"
        type="email"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="email@example.com"
      />
      <p v-if="errors.email" class="mt-1 text-sm text-error-500">{{ errors.email }}</p>
    </div>

    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Статус
      </label>
      <select
        v-model="formData.status"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option value="active">Активен</option>
        <option value="inactive">Неактивен</option>
      </select>
    </div>

    <div class="flex gap-3">
      <button
        type="submit"
        :disabled="submitting"
        class="flex-1 rounded-lg bg-brand-500 px-4 py-2.5 text-white hover:bg-brand-600 disabled:opacity-50"
      >
        {{ submitting ? 'Сохранение...' : 'Сохранить' }}
      </button>
      <button
        type="button"
        @click="$emit('cancel')"
        class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-gray-800 hover:bg-gray-50 dark:border-gray-700 dark:text-white dark:hover:bg-gray-800"
      >
        Отмена
      </button>
    </div>

  </form>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'
import type { Customer, CreateCustomerDto, CustomerStatus } from '@/types/customer.types'

interface Props {
  customer?: Customer
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateCustomerDto]
  cancel: []
}>()

const formData = ref<{ name: string; email: string; status: CustomerStatus }>({
  name: '',
  email: '',
  status: 'active',
})

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

watch(
  () => props.customer,
  (customer) => {
    if (customer) {
      formData.value = { name: customer.name, email: customer.email, status: customer.status }
    }
  },
  { immediate: true },
)

const handleSubmit = () => {
  errors.value = {}

  if (!formData.value.name.trim()) {
    errors.value.name = 'Обязательное поле'
    return
  }
  if (!formData.value.email.trim()) {
    errors.value.email = 'Обязательное поле'
    return
  }

  submitting.value = true
  emit('submit', { ...formData.value })
}
</script>