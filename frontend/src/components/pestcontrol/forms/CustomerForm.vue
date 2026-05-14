<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Name -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Название клиента *
      </label>
      <input
        v-model="formData.name"
        type="text"
        :class="[
          'h-11 w-full rounded-lg border bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:outline-hidden focus:ring-3 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30',
          errors.name
            ? 'border-error-500 focus:border-error-500 focus:ring-error-500/10'
            : 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800'
        ]"
        placeholder="Введите название клиента"
      />
      <p v-if="errors.name" class="mt-1 text-sm text-error-500">{{ errors.name }}</p>
    </div>

    <!-- Type -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Тип клиента *
      </label>
      <select
        v-model="formData.type"
        :class="[
          'h-11 w-full rounded-lg border bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:outline-hidden focus:ring-3 dark:bg-gray-900 dark:text-white/90',
          errors.type
            ? 'border-error-500 focus:border-error-500 focus:ring-error-500/10'
            : 'border-gray-300 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:focus:border-brand-800'
        ]"
      >
        <option value="">Выберите тип</option>
        <option value="individual">Физическое лицо</option>
        <option value="company">Компания</option>
      </select>
      <p v-if="errors.type" class="mt-1 text-sm text-error-500">{{ errors.type }}</p>
    </div>

    <!-- Contact Information -->
    <div class="space-y-4 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
      <h3 class="font-medium text-gray-800 dark:text-white">Контактная информация</h3>

      <div class="grid grid-cols-2 gap-4">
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
          <p v-if="errors.email" class="mt-1 text-sm text-error-500">
            {{ errors.email }}
          </p>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
            Телефон *
          </label>
          <input
            v-model="formData.phone"
            type="tel"
            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            placeholder="+380501234567"
          />
          <p v-if="errors.phone" class="mt-1 text-sm text-error-500">
            {{ errors.phone }}
          </p>
        </div>
      </div>
    </div>

    <!-- Billing Address -->
    <div class="space-y-4 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
      <h3 class="font-medium text-gray-800 dark:text-white">Адрес для выставления счетов</h3>

      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Улица *
        </label>
        <input
          v-model="formData.billing_address.street"
          type="text"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="Улица и номер дома"
        />
        <p v-if="errors['billing_address.street']" class="mt-1 text-sm text-error-500">
          {{ errors['billing_address.street'] }}
        </p>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
            Город *
          </label>
          <input
            v-model="formData.billing_address.city"
            type="text"
            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            placeholder="Город"
          />
          <p v-if="errors['billing_address.city']" class="mt-1 text-sm text-error-500">
            {{ errors['billing_address.city'] }}
          </p>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
            Почтовый индекс *
          </label>
          <input
            v-model="formData.billing_address.postal_code"
            type="text"
            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            placeholder="Индекс"
          />
          <p v-if="errors['billing_address.postal_code']" class="mt-1 text-sm text-error-500">
            {{ errors['billing_address.postal_code'] }}
          </p>
        </div>
      </div>

      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Страна *
        </label>
        <input
          v-model="formData.billing_address.country"
          type="text"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="Страна"
        />
        <p v-if="errors['billing_address.country']" class="mt-1 text-sm text-error-500">
          {{ errors['billing_address.country'] }}
        </p>
      </div>
    </div>

    <!-- Tax Number -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        ИНН / Налоговый номер
      </label>
      <input
        v-model="formData.tax_number"
        type="text"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="1234567890"
      />
    </div>

    <!-- Notes -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Примечания
      </label>
      <textarea
        v-model="formData.notes"
        rows="3"
        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Дополнительная информация о клиенте"
      ></textarea>
    </div>

    <!-- Status -->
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

    <!-- Buttons -->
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
import type { Customer, CreateCustomerDto, CustomerType } from '@/types/customer.types'
import { validateForm, validators } from '@/utils/validation'

interface Props {
  customer?: Customer
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateCustomerDto]
  cancel: []
}>()

const formData = ref<{
  name: string
  email: string
  phone: string
  type: CustomerType | ''
  billing_address: {
    street: string
    city: string
    postal_code: string
    country: string
  }
  tax_number: string
  notes: string
  status: 'active' | 'inactive'
}>({
  name: '',
  email: '',
  phone: '',
  type: '',
  billing_address: {
    street: '',
    city: '',
    postal_code: '',
    country: '',
  },
  tax_number: '',
  notes: '',
  status: 'active',
})

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

// Populate form if editing
watch(
  () => props.customer,
  (customer) => {
    if (customer) {
      formData.value = {
        name: customer.name,
        email: customer.email,
        phone: customer.phone,
        type: customer.type,
        billing_address: { ...customer.billing_address },
        tax_number: customer.tax_number || '',
        notes: customer.notes || '',
        status: customer.status,
      }
    }
  },
  { immediate: true },
)

const handleSubmit = () => {
  // Validate
  const validationData: Record<string, any> = {
    name: formData.value.name,
    email: formData.value.email,
    phone: formData.value.phone,
    type: formData.value.type,
    'billing_address.street': formData.value.billing_address.street,
    'billing_address.city': formData.value.billing_address.city,
    'billing_address.postal_code': formData.value.billing_address.postal_code,
    'billing_address.country': formData.value.billing_address.country,
  }

  const rules: Record<string, any> = {
    name: [validators.required(), validators.minLength(3)],
    email: [validators.required(), validators.email()],
    phone: [validators.required()],
    type: [validators.required()],
    'billing_address.street': [validators.required()],
    'billing_address.city': [validators.required()],
    'billing_address.postal_code': [validators.required()],
    'billing_address.country': [validators.required()],
  }

  errors.value = validateForm(validationData, rules)

  if (Object.keys(errors.value).length > 0) {
    // Show alert with validation errors
    const errorFields = Object.keys(errors.value)
      .map(key => {
        const fieldNames: Record<string, string> = {
          name: 'Название клиента',
          email: 'Email',
          phone: 'Телефон',
          type: 'Тип клиента',
          'billing_address.street': 'Улица',
          'billing_address.city': 'Город',
          'billing_address.postal_code': 'Почтовый индекс',
          'billing_address.country': 'Страна',
        }
        return fieldNames[key] || key
      })
      .join(', ')

    alert(`Пожалуйста, заполните все обязательные поля:\n${errorFields}`)
    return
  }

  // Build DTO
  const dto: CreateCustomerDto = {
    name: formData.value.name,
    email: formData.value.email,
    phone: formData.value.phone,
    type: formData.value.type as CustomerType,
    billing_address: formData.value.billing_address,
    status: formData.value.status,
  }

  if (formData.value.tax_number) {
    dto.tax_number = formData.value.tax_number
  }

  if (formData.value.notes) {
    dto.notes = formData.value.notes
  }

  submitting.value = true
  emit('submit', dto)
}
</script>
