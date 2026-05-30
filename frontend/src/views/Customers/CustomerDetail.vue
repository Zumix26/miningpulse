<template>
  <admin-layout>
    <div v-if="loading" class="py-12 text-center text-gray-500 dark:text-gray-400">Загрузка...</div>

    <div v-else-if="customer" class="space-y-6">
      <div>
        <button @click="$router.back()" class="mb-2 flex items-center text-sm text-brand-500 hover:text-brand-600">
          ← Назад к списку
        </button>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white">{{ customer.name }}</h1>
          <div class="flex gap-2">
            <button @click="showEditModal = true" class="rounded-lg bg-brand-500 px-4 py-2 text-sm text-white hover:bg-brand-600">
              Редактировать
            </button>
            <button @click="handleDelete" class="rounded-lg bg-error-500 px-4 py-2 text-sm text-white hover:bg-error-600">
              Удалить
            </button>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
          <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Информация о клиенте</h3>
          <div class="space-y-3">
            <div>
              <p class="text-sm text-gray-500 dark:text-gray-400">Тип</p>
              <p class="text-gray-800 dark:text-white">{{ CUSTOMER_TYPE_LABELS[customer.type] }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
              <a :href="`mailto:${customer.email}`" class="text-brand-500 hover:text-brand-600">{{ customer.email }}</a>
            </div>
            <div>
              <p class="text-sm text-gray-500 dark:text-gray-400">Телефон</p>
              <a :href="`tel:${customer.phone}`" class="text-brand-500 hover:text-brand-600">{{ customer.phone }}</a>
            </div>
            <div v-if="customer.tax_number">
              <p class="text-sm text-gray-500 dark:text-gray-400">ИНН</p>
              <p class="text-gray-800 dark:text-white">{{ customer.tax_number }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500 dark:text-gray-400">Статус</p>
              <span :class="customer.status === 'active' ? 'text-success-600' : 'text-gray-500'">
                {{ CUSTOMER_STATUS_LABELS[customer.status] }}
              </span>
            </div>
          </div>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
          <h3 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">Адрес для счетов</h3>
          <p class="text-gray-700 dark:text-gray-300">
            {{ customer.billing_address.street }}, {{ customer.billing_address.city }},
            {{ customer.billing_address.postal_code }}, {{ customer.billing_address.country }}
          </p>
        </div>
      </div>

      <!-- Branches with Buildings -->
      <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
            Филиалы ({{ branches.length }})
          </h3>
          <router-link to="/buildings" class="text-sm text-brand-500 hover:text-brand-600">
            Управление зданиями →
          </router-link>
        </div>

        <div v-if="branchesLoading" class="py-4 text-center text-gray-500">Загрузка...</div>
        <div v-else-if="branches.length === 0" class="py-4 text-center text-gray-500 dark:text-gray-400">
          Нет филиалов у этого клиента
        </div>
        <div v-else class="space-y-4">
          <div v-for="branch in branches" :key="branch.id" class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
            <p class="mb-2 font-medium text-gray-800 dark:text-white">{{ branch.name }}</p>
            <div v-if="getBuildingsForBranch(branch.id).length === 0" class="text-sm text-gray-400">
              Нет зданий в этом филиале
            </div>
            <div v-else class="space-y-1">
              <div
                v-for="building in getBuildingsForBranch(branch.id)"
                :key="building.id"
                class="flex items-center gap-2 text-sm"
              >
                <span class="text-gray-800 dark:text-white">{{ building.name }}</span>
                <span class="text-gray-400">—</span>
                <span class="text-gray-500 dark:text-gray-400">{{ building.address }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="customer.notes" class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
        <h3 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white">Примечания</h3>
        <p class="text-gray-700 dark:text-gray-300">{{ customer.notes }}</p>
      </div>
    </div>

    <customer-form-modal
      :is-open="showEditModal"
      :customer="customer"
      @close="showEditModal = false"
      @success="fetchCustomerDetails"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import CustomerFormModal from '@/components/pestcontrol/forms/CustomerFormModal.vue'
import { customersService } from '@/services/customers.service'
import { useCustomers } from '@/composables/useCustomers'
import { useBranches } from '@/composables/useBranches'
import { useBuildings } from '@/composables/useBuildings'
import type { Customer } from '@/types/customer.types'
import type { Building } from '@/types/building.types'
import { CUSTOMER_TYPE_LABELS, CUSTOMER_STATUS_LABELS } from '@/constants/labels'

const route = useRoute()
const router = useRouter()
const { deleteCustomer } = useCustomers()
const { branches, loading: branchesLoading, fetchBranches } = useBranches()
const { buildings, fetchBuildings } = useBuildings()

const customer = ref<Customer | null>(null)
const loading = ref(false)
const showEditModal = ref(false)

const getBuildingsForBranch = (branchId: string): Building[] =>
  buildings.value.filter((b) => b.branch_id === branchId)

const fetchCustomerDetails = async () => {
  loading.value = true
  try {
    const id = route.params.id as string
    customer.value = await customersService.getById(id)
    await fetchBranches(id)
    await fetchBuildings()
  } catch {
    alert('Ошибка при загрузке информации о клиенте')
  } finally {
    loading.value = false
  }
}

const handleDelete = async () => {
  if (!customer.value) return
  if (confirm(`Удалить клиента "${customer.value.name}"?`)) {
    try {
      await deleteCustomer(customer.value.id)
      router.push('/customers')
    } catch {
      alert('Ошибка при удалении клиента')
    }
  }
}

onMounted(fetchCustomerDetails)
</script>
