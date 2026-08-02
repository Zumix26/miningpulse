<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        ID устройства *
      </label>
      <input
        v-model="formData.hardware_id"
        type="text"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Например: GW-001-ABC123"
      />
      <p v-if="errors.hardware_id" class="mt-1 text-sm text-error-500">{{ errors.hardware_id }}</p>
    </div>

    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Объект
      </label>
      <select
        v-model="formData.facility_id"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option :value="undefined">Не выбрано</option>
        <option v-for="facility in facilities" :key="facility.id" :value="facility.id">
          {{ facility.name }}
        </option>
      </select>
    </div>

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
import { useFacilities } from '@/composables/useFacilities'

interface Props {
  gateway?: Gateway
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateGatewayDto]
  cancel: []
}>()

const { facilities, fetchFacilities } = useFacilities()

const formData = ref<{ hardware_id: string; facility_id?: string }>({
  hardware_id: '',
  facility_id: undefined,
})

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

onMounted(() => fetchFacilities())

watch(
  () => props.gateway,
  (gateway) => {
    if (gateway) {
      formData.value = {
        hardware_id: gateway.hardware_id,
        facility_id: gateway.facility_id ?? undefined,
      }
    }
  },
  { immediate: true },
)

const handleSubmit = () => {
  errors.value = {}
  if (!formData.value.hardware_id.trim()) {
    errors.value.hardware_id = 'Обязательное поле'
    return
  }

  const dto: CreateGatewayDto = {
    hardware_id: formData.value.hardware_id,
    facility_id: formData.value.facility_id ?? null,
  }

  submitting.value = true
  emit('submit', dto)
}
</script>
