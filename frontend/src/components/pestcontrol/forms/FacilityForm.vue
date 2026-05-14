<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Name -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Название объекта *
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
        placeholder="Введите название"
      />
      <p v-if="errors.name" class="mt-1 text-sm text-error-500">{{ errors.name }}</p>
    </div>

    <!-- Type -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Тип объекта *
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
        <option value="warehouse">Склад</option>
        <option value="restaurant">Ресторан</option>
        <option value="office">Офис</option>
        <option value="retail">Розница</option>
        <option value="industrial">Производство</option>
      </select>
      <p v-if="errors.type" class="mt-1 text-sm text-error-500">{{ errors.type }}</p>
    </div>

    <!-- Address -->
    <div class="space-y-4 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
      <h3 class="font-medium text-gray-800 dark:text-white">Адрес</h3>

      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Улица *
        </label>
        <input
          v-model="formData.address.street"
          type="text"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="Улица и номер дома"
        />
        <p v-if="errors['address.street']" class="mt-1 text-sm text-error-500">
          {{ errors['address.street'] }}
        </p>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
            Город *
          </label>
          <input
            v-model="formData.address.city"
            type="text"
            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            placeholder="Город"
          />
          <p v-if="errors['address.city']" class="mt-1 text-sm text-error-500">
            {{ errors['address.city'] }}
          </p>
        </div>

        <div>
          <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
            Почтовый индекс *
          </label>
          <input
            v-model="formData.address.postal_code"
            type="text"
            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            placeholder="Индекс"
          />
          <p v-if="errors['address.postal_code']" class="mt-1 text-sm text-error-500">
            {{ errors['address.postal_code'] }}
          </p>
        </div>
      </div>

      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Страна *
        </label>
        <input
          v-model="formData.address.country"
          type="text"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="Страна"
        />
        <p v-if="errors['address.country']" class="mt-1 text-sm text-error-500">
          {{ errors['address.country'] }}
        </p>
      </div>
    </div>

    <!-- Contact Information -->
    <div class="space-y-4 rounded-lg border border-gray-200 p-4 dark:border-gray-700">
      <h3 class="font-medium text-gray-800 dark:text-white">Контактная информация</h3>

      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Контактное лицо *
        </label>
        <input
          v-model="formData.contact_person"
          type="text"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="ФИО"
        />
        <p v-if="errors.contact_person" class="mt-1 text-sm text-error-500">
          {{ errors.contact_person }}
        </p>
      </div>

      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Телефон *
        </label>
        <input
          v-model="formData.contact_phone"
          type="tel"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="+380501234567"
        />
        <p v-if="errors.contact_phone" class="mt-1 text-sm text-error-500">
          {{ errors.contact_phone }}
        </p>
      </div>
    </div>

    <!-- Customer Selection -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Клиент
      </label>
      <select
        v-model="formData.customer_id"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option value="">Выберите клиента</option>
        <option v-for="customer in customers" :key="customer.id" :value="customer.id">
          {{ customer.name }}
        </option>
      </select>
    </div>

    <!-- Area -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Площадь (м²) *
      </label>
      <input
        v-model.number="formData.area"
        type="number"
        step="0.1"
        min="0"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="1500.5"
      />
      <p v-if="errors.area" class="mt-1 text-sm text-error-500">{{ errors.area }}</p>
    </div>

    <!-- Description -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Описание
      </label>
      <textarea
        v-model="formData.description"
        rows="3"
        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Дополнительная информация"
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
import { ref, watch, onMounted } from 'vue'
import type { Facility, CreateFacilityDto, FacilityType } from '@/types/facility.types'
import type { Customer } from '@/types/customer.types'
import { validateForm, validators } from '@/utils/validation'
import { customersService } from '@/services/customers.service'

interface Props {
  facility?: Facility
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateFacilityDto]
  cancel: []
}>()

const formData = ref<{
  name: string
  type: FacilityType | ''
  address: {
    street: string
    city: string
    postal_code: string
    country: string
  }
  contact_person: string
  contact_phone: string
  area: number | null
  description: string
  status: 'active' | 'inactive'
  customer_id: string
}>({
  name: '',
  type: '',
  address: {
    street: '',
    city: '',
    postal_code: '',
    country: '',
  },
  contact_person: '',
  contact_phone: '',
  area: null,
  description: '',
  status: 'active',
  customer_id: '',
})

const errors = ref<Record<string, string>>({})
const submitting = ref(false)
const customers = ref<Customer[]>([])

// Load customers
onMounted(async () => {
  try {
    customers.value = await customersService.getAll()
  } catch (error) {
    console.error('Error fetching customers:', error)
  }
})

// Populate form if editing
watch(
  () => props.facility,
  (facility) => {
    if (facility) {
      formData.value = {
        name: facility.name,
        type: facility.type,
        address: { ...facility.address },
        contact_person: facility.contact_person,
        contact_phone: facility.contact_phone,
        area: facility.area,
        description: facility.description || '',
        status: facility.status,
        customer_id: facility.customer_id || '',
      }
    }
  },
  { immediate: true },
)

const handleSubmit = () => {
  // Validate
  const validationData: Record<string, any> = {
    name: formData.value.name,
    type: formData.value.type,
    'address.street': formData.value.address.street,
    'address.city': formData.value.address.city,
    'address.postal_code': formData.value.address.postal_code,
    'address.country': formData.value.address.country,
    contact_person: formData.value.contact_person,
    contact_phone: formData.value.contact_phone,
    area: formData.value.area,
  }

  const rules: Record<string, any> = {
    name: [validators.required(), validators.minLength(3)],
    type: [validators.required()],
    'address.street': [validators.required()],
    'address.city': [validators.required()],
    'address.postal_code': [validators.required()],
    'address.country': [validators.required()],
    contact_person: [validators.required()],
    contact_phone: [validators.required()],
    area: [validators.required(), validators.isNumber()],
  }

  errors.value = validateForm(validationData, rules)

  if (Object.keys(errors.value).length > 0) {

    // Show alert with validation errors
    const errorFields = Object.keys(errors.value)
      .map(key => {
        const fieldNames: Record<string, string> = {
          name: 'Название объекта',
          type: 'Тип объекта',
          'address.street': 'Улица',
          'address.city': 'Город',
          'address.postal_code': 'Почтовый индекс',
          'address.country': 'Страна',
          contact_person: 'Контактное лицо',
          contact_phone: 'Телефон',
          area: 'Площадь'
        }
        return fieldNames[key] || key
      })
      .join(', ')

    alert(`Пожалуйста, заполните все обязательные поля:\n${errorFields}`)
    return
  }

  // Build DTO
  const dto: CreateFacilityDto = {
    name: formData.value.name,
    type: formData.value.type as FacilityType,
    address: formData.value.address,
    contact_person: formData.value.contact_person,
    contact_phone: formData.value.contact_phone,
    area: formData.value.area!,
    status: formData.value.status,
  }

  if (formData.value.description) {
    dto.description = formData.value.description
  }

  if (formData.value.customer_id) {
    dto.customer_id = formData.value.customer_id
  }

  submitting.value = true
  emit('submit', dto)
}
</script>
