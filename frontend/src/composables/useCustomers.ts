import { ref } from 'vue'
import { customersService } from '@/services/customers.service'
import type { Customer, CreateCustomerDto, UpdateCustomerDto } from '@/types/customer.types'

export function useCustomers() {
  const customers = ref<Customer[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchCustomers = async () => {
    loading.value = true
    error.value = null
    try {
      customers.value = await customersService.getAll()
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки клиентов'
    } finally {
      loading.value = false
    }
  }

  const createCustomer = async (data: CreateCustomerDto) => {
    loading.value = true
    error.value = null
    try {
      const created = await customersService.create(data)
      customers.value.push(created)
      return created
    } catch (e: any) {
      error.value = e.message || 'Ошибка создания клиента'
      throw e
    } finally {
      loading.value = false
    }
  }

  const updateCustomer = async (id: string, data: UpdateCustomerDto) => {
    loading.value = true
    error.value = null
    try {
      const updated = await customersService.update(id, data)
      const index = customers.value.findIndex((c) => c.id === id)
      if (index !== -1) customers.value[index] = updated
      return updated
    } catch (e: any) {
      error.value = e.message || 'Ошибка обновления клиента'
      throw e
    } finally {
      loading.value = false
    }
  }

  const deleteCustomer = async (id: string) => {
    loading.value = true
    error.value = null
    try {
      await customersService.delete(id)
      customers.value = customers.value.filter((c) => c.id !== id)
    } catch (e: any) {
      error.value = e.message || 'Ошибка удаления клиента'
      throw e
    } finally {
      loading.value = false
    }
  }

  return { customers, loading, error, fetchCustomers, createCustomer, updateCustomer, deleteCustomer }
}