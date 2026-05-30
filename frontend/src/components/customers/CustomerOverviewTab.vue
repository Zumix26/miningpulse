<template>
  <div class="space-y-6">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">Тип</p>
        <p class="mt-1 font-semibold text-gray-800 dark:text-white">{{ CUSTOMER_TYPE_LABELS[customer.type] }}</p>
      </div>
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <p class="text-sm text-gray-500 dark:text-gray-400">Статус</p>
        <p class="mt-1 font-semibold" :class="customer.status === 'active' ? 'text-success-600' : 'text-gray-500'">
          {{ CUSTOMER_STATUS_LABELS[customer.status] }}
        </p>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <h3 class="mb-4 font-semibold text-gray-800 dark:text-white">Контактная информация</h3>
      <div class="space-y-3">
        <div>
          <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
          <a :href="`mailto:${customer.email}`" class="text-brand-500 hover:text-brand-600">{{ customer.email }}</a>
        </div>
        <div>
          <p class="text-sm text-gray-500 dark:text-gray-400">Телефон</p>
          <a :href="`tel:${customer.phone}`" class="text-brand-500 hover:text-brand-600">{{ customer.phone }}</a>
        </div>
        <div v-if="customer.tax_number">
          <p class="text-sm text-gray-500 dark:text-gray-400">ИНН / Налоговый номер</p>
          <p class="text-gray-800 dark:text-white">{{ customer.tax_number }}</p>
        </div>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <h3 class="mb-4 font-semibold text-gray-800 dark:text-white">Адрес для выставления счетов</h3>
      <p class="text-gray-700 dark:text-gray-300">
        {{ customer.billing_address.street }}, {{ customer.billing_address.city }},
        {{ customer.billing_address.postal_code }}, {{ customer.billing_address.country }}
      </p>
    </div>

    <div v-if="customer.notes" class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <h3 class="mb-2 font-semibold text-gray-800 dark:text-white">Примечания</h3>
      <p class="text-gray-700 dark:text-gray-300">{{ customer.notes }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Customer } from '@/types/customer.types'
import { CUSTOMER_TYPE_LABELS, CUSTOMER_STATUS_LABELS } from '@/constants/labels'

defineProps<{ customer: Customer }>()
</script>