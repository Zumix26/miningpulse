<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">

    <!-- Device type selector (only on create) -->
    <div v-if="!trap">
      <label class="mb-3 block text-sm font-medium text-gray-800 dark:text-white">
        Тип ловушки *
      </label>
      <div class="flex gap-3">
        <button
          type="button"
          @click="formData.device_type = 'mouse_trap'"
          :class="[
            'flex-1 rounded-lg border-2 px-4 py-3 text-sm font-medium transition-colors',
            formData.device_type === 'mouse_trap'
              ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-900/20 dark:text-brand-400'
              : 'border-gray-200 text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:text-gray-400',
          ]"
        >
          <div class="flex flex-col items-center gap-1">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2v-4M9 21H5a2 2 0 01-2-2v-4m0 0h18" />
            </svg>
            <span>Мышеловка</span>
          </div>
        </button>
        <button
          type="button"
          @click="formData.device_type = 'photo_trap'"
          :class="[
            'flex-1 rounded-lg border-2 px-4 py-3 text-sm font-medium transition-colors',
            formData.device_type === 'photo_trap'
              ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-900/20 dark:text-brand-400'
              : 'border-gray-200 text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:text-gray-400',
          ]"
        >
          <div class="flex flex-col items-center gap-1">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Фотоловушка</span>
          </div>
        </button>
      </div>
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
        placeholder="Например: MT-001-ABC123"
      />
      <p v-if="errors.hardware_id" class="mt-1 text-sm text-error-500">{{ errors.hardware_id }}</p>
    </div>

    <!-- Connection Type -->
    <div>
      <label class="mb-3 block text-sm font-medium text-gray-800 dark:text-white">
        Тип подключения *
      </label>
      <div class="flex gap-3">
        <button
          type="button"
          @click="formData.connection_type = 'network'"
          :class="[
            'flex-1 rounded-lg border-2 px-4 py-3 text-sm font-medium transition-colors',
            formData.connection_type === 'network'
              ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-900/20 dark:text-brand-400'
              : 'border-gray-200 text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:text-gray-400',
          ]"
        >
          <div class="flex flex-col items-center gap-1">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
            </svg>
            <span>Сеть</span>
          </div>
        </button>
        <button
          type="button"
          @click="formData.connection_type = 'gateway'"
          :class="[
            'flex-1 rounded-lg border-2 px-4 py-3 text-sm font-medium transition-colors',
            formData.connection_type === 'gateway'
              ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-900/20 dark:text-brand-400'
              : 'border-gray-200 text-gray-600 hover:border-gray-300 dark:border-gray-700 dark:text-gray-400',
          ]"
        >
          <div class="flex flex-col items-center gap-1">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
            </svg>
            <span>Через шлюз</span>
          </div>
        </button>
      </div>
    </div>

    <!-- Gateway selector -->
    <div v-if="formData.connection_type === 'gateway'">
      <label class="mb-2 block text-sm font-medium text-gray-800 dark:text-white">
        Шлюз *
      </label>
      <select
        v-model="formData.gateway_id"
        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
      >
        <option :value="null">Выберите шлюз</option>
        <option v-for="gateway in gateways" :key="gateway.id" :value="gateway.id">
          {{ gateway.hardware_id }}
        </option>
      </select>
      <p v-if="errors.gateway_id" class="mt-1 text-sm text-error-500">{{ errors.gateway_id }}</p>
      <p v-if="gateways.length === 0" class="mt-1 text-xs text-gray-400">
        Нет доступных шлюзов. Сначала зарегистрируйте шлюз.
      </p>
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
import type { Trap, CreateTrapDto, ConnectionType, TrapDeviceType } from '@/types/trap.types'
import type { Gateway } from '@/types/gateway.types'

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
  device_type: TrapDeviceType
  hardware_id: string
  connection_type: ConnectionType
  gateway_id: string | null
}>({
  device_type: 'mouse_trap',
  hardware_id: '',
  connection_type: 'gateway',
  gateway_id: null,
})

const errors = ref<Record<string, string>>({})
const submitting = ref(false)

watch(
  () => props.trap,
  (trap) => {
    if (trap) {
      formData.value = {
        device_type: trap.device_type,
        hardware_id: trap.hardware_id,
        connection_type: trap.connection_type,
        gateway_id: trap.gateway_id,
      }
    }
  },
  { immediate: true },
)

watch(
  () => formData.value.connection_type,
  (type) => {
    if (type === 'network') formData.value.gateway_id = null
  },
)

const handleSubmit = () => {
  errors.value = {}

  if (!formData.value.hardware_id.trim()) {
    errors.value.hardware_id = 'Обязательное поле'
    return
  }

  if (formData.value.connection_type === 'gateway' && !formData.value.gateway_id) {
    errors.value.gateway_id = 'Выберите шлюз'
    return
  }

  submitting.value = true
  emit('submit', {
    device_type: formData.value.device_type,
    hardware_id: formData.value.hardware_id,
    connection_type: formData.value.connection_type,
    gateway_id: formData.value.connection_type === 'gateway' ? formData.value.gateway_id : null,
  })
}
</script>