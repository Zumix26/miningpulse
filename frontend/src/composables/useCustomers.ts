import { ref, computed } from 'vue'
import { customersService } from '@/services/customers.service'
import type {
  Customer,
  CustomerWithFacilities,
  CreateCustomerDto,
  UpdateCustomerDto,
  CustomerFilters,
} from '@/types/customer.types'

export function useCustomers() {
  const customers = ref<Customer[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchCustomers = async (filters?: CustomerFilters) => {
    loading.value = true
    error.value = null
    try {
      customers.value = await customersService.getAll(filters)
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
      const newCustomer = await customersService.create(data)
      customers.value.push(newCustomer)
      return newCustomer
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
      if (index !== -1) {
        customers.value[index] = updated
      }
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

  const activeCustomers = computed(() => customers.value.filter((c) => c.status === 'active'))

  const inactiveCustomers = computed(() =>
    customers.value.filter((c) => c.status === 'inactive'),
  )

  const customersByType = computed(() => {
    const byType: Record<string, Customer[]> = {
      individual: [],
      company: [],
    }

    customers.value.forEach((customer) => {
      if (byType[customer.type]) {
        byType[customer.type].push(customer)
      }
    })

    return byType
  })

  const statistics = computed(() => ({
    total: customers.value.length,
    active: activeCustomers.value.length,
    inactive: inactiveCustomers.value.length,
    byType: {
      individual: customersByType.value.individual.length,
      company: customersByType.value.company.length,
    },
  }))

  return {
    customers,
    loading,
    error,
    fetchCustomers,
    createCustomer,
    updateCustomer,
    deleteCustomer,
    activeCustomers,
    inactiveCustomers,
    customersByType,
    statistics,
  }
}
