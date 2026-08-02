<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">

    <!-- Hardware ID -->
    <div>
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        ID устройства *
      </label>
      <input
        v-model="formData.hardware_id"
        type="text"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
        placeholder="Например: RSN-001-ABC123"
      />
      <p v-if="errors.hardware_id" class="mt-1 text-sm text-error-500">{{ errors.hardware_id }}</p>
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
import type { RackSensorNode, CreateRackSensorNodeDto } from '@/types/rack-sensor-node.types'

interface Props {
  node?: RackSensorNode
}

const props = defineProps<Props>()

const emit = defineEmits<{
  submit: [data: CreateRackSensorNodeDto]
  cancel: []
}>()

const formData = ref<{ hardware_id: string }>({
  hardware_id: '',
})

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

watch(
  () => props.node,
  (node) => {
    if (node) {
      formData.value = {
        hardware_id: node.hardware_id,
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

  submitting.value = true
  emit('submit', {
    hardware_id: formData.value.hardware_id,
  })
}
</script>
