<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Name -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Название шлюза *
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

    <!-- Facility (Optional) -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Объект
      </label>
      <select
        v-model="formData.facility_id"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option :value="undefined">Не выбран</option>
        <option v-for="facility in facilities" :key="facility.id" :value="facility.id">
          {{ facility.name }}
        </option>
      </select>
      <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
        Необязательное поле - выберите объект, к которому относится этот шлюз
      </p>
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
import { ref, watch, onMounted } from 'vue'
import type { Gateway, CreateGatewayDto } from '@/types/gateway.types'
import { validateForm, validators } from '@/utils/validation'
import { useFacilities } from '@/composables/useFacilities'

interface Props {
  gateway?: Gateway
  facilityId?: string
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateGatewayDto]
  cancel: []
}>()

const { facilities, fetchFacilities } = useFacilities()

const formData = ref<{
  name: string
  hardware_id: string
  facility_id?: string
  status?: 'online' | 'offline' | 'maintenance'
}>({
  name: '',
  hardware_id: '',
  facility_id: undefined,
  status: 'online',
})

const latitude = ref<number | null>(null)
const longitude = ref<number | null>(null)

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

onMounted(() => {
  fetchFacilities()

  // Pre-populate facility if facilityId is provided
  if (props.facilityId && !props.gateway) {
    formData.value.facility_id = props.facilityId
  }
})

// Populate form if editing
watch(
  () => props.gateway,
  (gateway) => {
    if (gateway) {
      formData.value = {
        name: gateway.name,
        hardware_id: gateway.hardware_id,
        facility_id: gateway.facility_id || undefined,
        status: gateway.status,
      }
      if (gateway.location) {
        latitude.value = gateway.location.latitude
        longitude.value = gateway.location.longitude
      }
    }
  },
  { immediate: true },
)

// Watch for facilityId changes
watch(
  () => props.facilityId,
  (newFacilityId) => {
    if (newFacilityId && !props.gateway) {
      formData.value.facility_id = newFacilityId
    }
  },
  { immediate: true },
)

const handleSubmit = () => {
  // Validate
  const validationData: Record<string, any> = {
    name: formData.value.name,
    hardware_id: formData.value.hardware_id,
  }

  const rules: Record<string, any> = {
    name: [validators.required(), validators.minLength(3)],
    hardware_id: [validators.required()],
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
  const dto: CreateGatewayDto = {
    name: formData.value.name,
    hardware_id: formData.value.hardware_id,
    status: formData.value.status,
  }

  // Add facility_id if selected
  if (formData.value.facility_id) {
    dto.facility_id = formData.value.facility_id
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
