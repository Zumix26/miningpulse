<template>
  <div class="space-y-6">
    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <!-- Total Facilities -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего объектов</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ facilitiesCount }}
            </p>
          </div>
          <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900/20">
            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Active Facilities -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Активные</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ activeFacilities }}
            </p>
          </div>
          <div class="rounded-lg bg-success-100 p-3 dark:bg-success-900/20">
            <svg class="h-6 w-6 text-success-600 dark:text-success-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Total Gateways -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего шлюзов</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ totalGateways }}
            </p>
          </div>
          <div class="rounded-lg bg-purple-100 p-3 dark:bg-purple-900/20">
            <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Customer Info -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
      <!-- Customer Information -->
      <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
          Информация о клиенте
        </h3>
        <div class="space-y-4">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Название</p>
            <p class="mt-1 text-gray-800 dark:text-white">{{ customer.name }}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Тип</p>
            <span
              class="mt-1 inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
              :class="getTypeClass(customer.type)"
            >
              {{ CUSTOMER_TYPE_LABELS[customer.type] }}
            </span>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</p>
            <a
              :href="`mailto:${customer.email}`"
              class="mt-1 text-brand-500 hover:text-brand-600"
            >
              {{ customer.email }}
            </a>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Телефон</p>
            <a
              :href="`tel:${customer.phone}`"
              class="mt-1 text-brand-500 hover:text-brand-600"
            >
              {{ customer.phone }}
            </a>
          </div>
          <div v-if="customer.tax_number">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">ИНН / Налоговый номер</p>
            <p class="mt-1 text-gray-800 dark:text-white">{{ customer.tax_number }}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Статус</p>
            <span
              class="mt-1 inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
              :class="getStatusClass(customer.status)"
            >
              <span class="h-2 w-2 rounded-full" :class="getStatusDotClass(customer.status)"></span>
              {{ CUSTOMER_STATUS_LABELS[customer.status] }}
            </span>
          </div>
        </div>
      </div>

      <!-- Billing Address -->
      <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
          Адрес для выставления счетов
        </h3>
        <div class="space-y-4">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Улица</p>
            <p class="mt-1 text-gray-800 dark:text-white">{{ customer.billing_address.street }}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Город</p>
            <p class="mt-1 text-gray-800 dark:text-white">{{ customer.billing_address.city }}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Почтовый индекс</p>
            <p class="mt-1 text-gray-800 dark:text-white">{{ customer.billing_address.postal_code }}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Страна</p>
            <p class="mt-1 text-gray-800 dark:text-white">{{ customer.billing_address.country }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Notes (if exists) -->
    <div v-if="customer.notes" class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
      <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Примечания</h3>
      <p class="text-gray-800 dark:text-white">{{ customer.notes }}</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Customer } from '@/types/customer.types'
import { CUSTOMER_TYPE_LABELS, CUSTOMER_STATUS_LABELS } from '@/constants/labels'

interface Props {
  customer: Customer
  facilitiesCount: number
  activeFacilities: number
  totalGateways: number
}

defineProps<Props>()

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
