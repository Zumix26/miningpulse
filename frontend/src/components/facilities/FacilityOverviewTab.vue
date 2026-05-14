<template>
  <div class="space-y-6">
    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <!-- Total Gateways -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего шлюзов</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ gatewayCount }}
            </p>
          </div>
          <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900/20">
            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Total Traps -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего ловушек</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ totalTraps || 0 }}
            </p>
          </div>
          <div class="rounded-lg bg-purple-100 p-3 dark:bg-purple-900/20">
            <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Active Traps -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Активные</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ activeTraps || 0 }}
            </p>
          </div>
          <div class="rounded-lg bg-success-100 p-3 dark:bg-success-900/20">
            <svg class="h-6 w-6 text-success-600 dark:text-success-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </div>

      <!-- Total Events -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего событий</p>
            <p class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
              {{ totalEvents || 0 }}
            </p>
          </div>
          <div class="rounded-lg bg-orange-100 p-3 dark:bg-orange-900/20">
            <svg class="h-6 w-6 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Facility Info & Quick Stats -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      <!-- Facility Information -->
      <div class="lg:col-span-2">
        <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
          <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            Информация об объекте
          </h3>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Название</p>
              <p class="mt-1 text-gray-800 dark:text-white">{{ facility.name }}</p>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Тип</p>
              <span
                class="mt-1 inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                :class="getTypeClass(facility.type)"
              >
                {{ FACILITY_TYPE_LABELS[facility.type] }}
              </span>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Площадь</p>
              <p class="mt-1 text-gray-800 dark:text-white">{{ facility.area }} м²</p>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Статус</p>
              <span
                class="mt-1 inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
                :class="getStatusClass(facility.status)"
              >
                <span class="h-2 w-2 rounded-full" :class="getStatusDotClass(facility.status)"></span>
                {{ FACILITY_STATUS_LABELS[facility.status] }}
              </span>
            </div>
            <div class="sm:col-span-2">
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Адрес</p>
              <p class="mt-1 text-gray-800 dark:text-white">
                {{ facility.address.street }}, {{ facility.address.city }},
                {{ facility.address.postal_code }}, {{ facility.address.country }}
              </p>
            </div>
            <div v-if="facility.description" class="sm:col-span-2">
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Описание</p>
              <p class="mt-1 text-gray-800 dark:text-white">{{ facility.description }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Information -->
      <div>
        <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
          <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            Контактная информация
          </h3>
          <div class="space-y-4">
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Контактное лицо</p>
              <p class="mt-1 text-gray-800 dark:text-white">{{ facility.contact_person }}</p>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Телефон</p>
              <a
                :href="`tel:${facility.contact_phone}`"
                class="mt-1 block text-brand-500 hover:text-brand-600"
              >
                {{ facility.contact_phone }}
              </a>
            </div>
            <div>
              <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</p>
              <a
                :href="`mailto:${facility.contact_email}`"
                class="mt-1 block text-brand-500 hover:text-brand-600"
              >
                {{ facility.contact_email }}
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Facility } from '@/types/facility.types'
import { FACILITY_TYPE_LABELS, FACILITY_STATUS_LABELS } from '@/constants/labels'

interface Props {
  facility: Facility
  gatewayCount: number
  totalTraps?: number
  activeTraps?: number
  totalEvents?: number
}

defineProps<Props>()

const getTypeClass = (type: string) => {
  const classes = {
    warehouse: 'bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-400',
    restaurant: 'bg-orange-50 text-orange-700 dark:bg-orange-900/20 dark:text-orange-400',
    office: 'bg-purple-50 text-purple-700 dark:bg-purple-900/20 dark:text-purple-400',
    retail: 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-400',
    industrial: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
  }
  return classes[type as keyof typeof classes] || classes.office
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
