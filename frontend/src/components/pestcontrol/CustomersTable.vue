<template>
  <div class="max-w-full overflow-x-auto">
    <table class="w-full table-auto">
      <thead>
        <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-800">
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Название</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Тип</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Email</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Телефон</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Город</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
          <th class="px-4 py-4 font-medium text-gray-800 dark:text-white">Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="loading" class="border-b border-gray-200 dark:border-gray-700">
          <td colspan="7" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Загрузка...
          </td>
        </tr>
        <tr
          v-else-if="customers.length === 0"
          class="border-b border-gray-200 dark:border-gray-700"
        >
          <td colspan="7" class="px-4 py-8 text-center text-gray-600 dark:text-gray-400">
            Нет клиентов. Создайте первого клиента
          </td>
        </tr>
        <tr
          v-else
          v-for="customer in customers"
          :key="customer.id"
          class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
        >
          <td class="px-4 py-5">
            <router-link
              :to="`/customers/${customer.id}`"
              class="font-medium text-brand-500 hover:text-brand-600"
            >
              {{ customer.name }}
            </router-link>
            <p v-if="customer.tax_number" class="text-xs text-gray-500 dark:text-gray-400">
              ИНН: {{ customer.tax_number }}
            </p>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
              :class="getTypeClass(customer.type)"
            >
              {{ CUSTOMER_TYPE_LABELS[customer.type] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <a
              :href="`mailto:${customer.email}`"
              class="text-gray-800 hover:text-brand-500 dark:text-white"
            >
              {{ customer.email }}
            </a>
          </td>
          <td class="px-4 py-5">
            <a
              :href="`tel:${customer.phone}`"
              class="text-gray-800 hover:text-brand-500 dark:text-white"
            >
              {{ customer.phone }}
            </a>
          </td>
          <td class="px-4 py-5">
            <p class="text-gray-800 dark:text-white">{{ customer.billing_address.city }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400">
              {{ customer.billing_address.country }}
            </p>
          </td>
          <td class="px-4 py-5">
            <span
              class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
              :class="getStatusClass(customer.status)"
            >
              <span
                class="h-2 w-2 rounded-full"
                :class="getStatusDotClass(customer.status)"
              ></span>
              {{ CUSTOMER_STATUS_LABELS[customer.status] }}
            </span>
          </td>
          <td class="px-4 py-5">
            <div class="flex items-center gap-2">
              <button
                @click="$emit('edit', customer)"
                class="rounded-lg p-2 text-brand-500 hover:bg-brand-50 dark:hover:bg-brand-900/20"
                title="Редактировать"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
              </button>
              <button
                @click="$emit('delete', customer)"
                class="rounded-lg p-2 text-error-500 hover:bg-error-50 dark:hover:bg-error-900/20"
                title="Удалить"
              >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                  />
                </svg>
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup lang="ts">
import type { Customer } from '@/types/customer.types'
import { CUSTOMER_TYPE_LABELS, CUSTOMER_STATUS_LABELS } from '@/constants/labels'

interface Props {
  customers: Customer[]
  loading?: boolean
}

withDefaults(defineProps<Props>(), {
  loading: false,
})

defineEmits<{
  edit: [customer: Customer]
  delete: [customer: Customer]
}>()

const getTypeClass = (type: string) => {
  const classes = {
    individual: 'bg-purple-50 text-purple-700 dark:bg-purple-900/20 dark:text-purple-400',
    company: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
  }
  return classes[type as keyof typeof classes] || classes.individual
}

const getStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

const getStatusDotClass = (status: string) => {
  const classes = {
    active: 'bg-success-500',
    inactive: 'bg-gray-500',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}
</script>
