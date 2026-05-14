<template>
  <admin-layout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Клиенты</h1>
      <button
        @click="openCreateModal"
        class="rounded-lg bg-brand-500 px-4 py-2 text-white hover:bg-brand-600"
      >
        Создать клиента
      </button>
    </div>
    <component-card title="Список клиентов">
      <customers-table
        :customers="customers"
        :loading="loading"
        @edit="handleEdit"
        @delete="handleDelete"
      />
    </component-card>

    <customer-form-modal
      :is-open="showModal"
      :customer="selectedCustomer"
      @close="closeModal"
      @success="handleSuccess"
    />
  </admin-layout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AdminLayout from '@/components/layout/AdminLayout.vue'
import ComponentCard from '@/components/common/ComponentCard.vue'
import CustomersTable from '@/components/pestcontrol/CustomersTable.vue'
import CustomerFormModal from '@/components/pestcontrol/forms/CustomerFormModal.vue'
import { useCustomers } from '@/composables/useCustomers'
import type { Customer } from '@/types/customer.types'

const { customers, loading, fetchCustomers, deleteCustomer } = useCustomers()

const showModal = ref(false)
const selectedCustomer = ref<Customer | undefined>(undefined)

const openCreateModal = () => {
  selectedCustomer.value = undefined
  showModal.value = true
}

const handleEdit = (customer: Customer) => {
  selectedCustomer.value = customer
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
  selectedCustomer.value = undefined
}

const handleSuccess = () => {
  fetchCustomers()
}

const handleDelete = async (customer: Customer) => {
  if (confirm(`Вы уверены, что хотите удалить клиента "${customer.name}"?`)) {
    try {
      await deleteCustomer(customer.id)
    } catch (error) {
      alert('Ошибка при удалении клиента')
    }
  }
}

onMounted(() => {
  fetchCustomers()
})
</script>
