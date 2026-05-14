<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Name -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Название ловушки *
      </label>
      <input
        v-model="formData.name"
        type="text"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Введите название"
      />
      <p v-if="errors.name" class="mt-1 text-sm text-error-500">{{ errors.name }}</p>
    </div>

    <!-- Hardware ID -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        ID устройства *
      </label>
      <input
        v-model="formData.hardware_id"
        type="text"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Введите ID устройства"
      />
      <p v-if="errors.hardware_id" class="mt-1 text-sm text-error-500">{{ errors.hardware_id }}</p>
    </div>

    <!-- Gateway -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Шлюз *
      </label>
      <select
        v-model="formData.gateway_id"
        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option value="">Выберите шлюз</option>
        <option v-for="gateway in gateways" :key="gateway.id" :value="gateway.id">
          {{ gateway.name }}
        </option>
      </select>
      <p v-if="errors.gateway_id" class="mt-1 text-sm text-error-500">{{ errors.gateway_id }}</p>
    </div>

    <!-- Type -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Тип вредителя *
      </label>
      <select
        v-model="formData.type"
        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option value="">Выберите тип</option>
        <option value="rat">Крыса</option>
        <option value="mouse">Мышь</option>
        <option value="insect">Насекомое</option>
      </select>
      <p v-if="errors.type" class="mt-1 text-sm text-error-500">{{ errors.type }}</p>
    </div>

    <!-- Coordinates (Optional) -->
    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Широта
        </label>
        <input
          v-model.number="latitude"
          type="number"
          step="any"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="-90 до 90"
        />
        <p v-if="errors['location.latitude']" class="mt-1 text-sm text-error-500">
          {{ errors['location.latitude'] }}
        </p>
      </div>
      <div>
        <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
          Долгота
        </label>
        <input
          v-model.number="longitude"
          type="number"
          step="any"
          class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
          placeholder="-180 до 180"
        />
        <p v-if="errors['location.longitude']" class="mt-1 text-sm text-error-500">
          {{ errors['location.longitude'] }}
        </p>
      </div>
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
import type { Trap, CreateTrapDto } from '@/types/trap.types'
import type { Gateway } from '@/types/gateway.types'
import { validateForm, validators } from '@/utils/validation'

interface Props {
  trap?: Trap
  gateways: Gateway[]
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateTrapDto]
  cancel: []
}>()

const formData = ref<{
  name: string
  hardware_id: string
  gateway_id: string
  type: 'rat' | 'mouse' | 'insect'
  status?: 'active' | 'inactive' | 'maintenance' | 'faulty'
}>({
  name: '',
  hardware_id: '',
  gateway_id: '',
  type: 'rat',
  status: 'active',
})

const latitude = ref<number | null>(null)
const longitude = ref<number | null>(null)

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

// Populate form if editing
watch(
  () => props.trap,
  (trap) => {
    if (trap) {
      formData.value = {
        name: trap.name,
        hardware_id: trap.hardware_id,
        gateway_id: trap.gateway_id,
        type: trap.type,
        status: trap.status,
      }
      if (trap.location) {
        latitude.value = trap.location.latitude
        longitude.value = trap.location.longitude
      }
    }
  },
  { immediate: true },
)

const handleSubmit = () => {
  // Validate
  const validationData: Record<string, any> = {
    name: formData.value.name,
    hardware_id: formData.value.hardware_id,
    gateway_id: formData.value.gateway_id,
    type: formData.value.type,
  }

  const rules: Record<string, any> = {
    name: [validators.required(), validators.minLength(3)],
    hardware_id: [validators.required()],
    gateway_id: [validators.required('Выберите шлюз')],
    type: [validators.required('Выберите тип вредителя')],
  }

  // Validate coordinates if provided
  if (latitude.value !== null || longitude.value !== null) {
    validationData['location.latitude'] = latitude.value
    validationData['location.longitude'] = longitude.value
    rules['location.latitude'] = [validators.required(), validators.latitude()]
    rules['location.longitude'] = [validators.required(), validators.longitude()]
  }

  errors.value = validateForm(validationData, rules)

  if (Object.keys(errors.value).length > 0) {
    return
  }

  // Build DTO
  const dto: CreateTrapDto = {
    name: formData.value.name,
    hardware_id: formData.value.hardware_id,
    gateway_id: formData.value.gateway_id,
    type: formData.value.type,
    status: formData.value.status,
  }

  // Add location if coordinates provided
  if (
    latitude.value !== null &&
    longitude.value !== null &&
    !isNaN(latitude.value) &&
    !isNaN(longitude.value)
  ) {
    dto.location = {
      latitude: latitude.value,
      longitude: longitude.value,
    }
  }

  submitting.value = true
  emit('submit', dto)
}
</script>
