<template>
  <div>
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Ловушки</h3>
      <button
        @click="handleAddTrap"
        class="rounded-lg bg-brand-500 px-4 py-2 text-center text-sm text-white hover:bg-brand-600"
      >
        Добавить ловушку
      </button>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="text-gray-600 dark:text-gray-400">Загрузка...</div>
    </div>

    <div v-else-if="traps.length === 0" class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
      <div class="py-8 text-center text-gray-600 dark:text-gray-400">
        Нет подключенных ловушек
      </div>
    </div>

    <div v-else class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
      <div class="max-w-full overflow-x-auto">
        <table class="w-full table-auto">
          <thead>
            <tr class="border-b border-gray-200 bg-gray-50 text-left dark:border-gray-700 dark:bg-gray-700">
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Название</th>
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Тип</th>
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Статус</th>
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Шлюз</th>
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Улов</th>
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Батарея</th>
              <th class="px-6 py-4 font-medium text-gray-800 dark:text-white">Последнее событие</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="trap in traps"
              :key="trap.id"
              class="border-b border-gray-200 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800/50"
            >
              <td class="px-6 py-5">
                <router-link
                  :to="`/traps/${trap.id}`"
                  class="font-medium text-brand-500 hover:text-brand-600"
                >
                  {{ trap.name }}
                </router-link>
                <p class="text-xs text-gray-500 dark:text-gray-400">
                  {{ trap.hardware_id }}
                </p>
              </td>
              <td class="px-6 py-5">
                <span class="text-gray-800 dark:text-white">
                  {{ TRAP_TYPE_LABELS[trap.type] }}
                </span>
              </td>
              <td class="px-6 py-5">
                <span
                  class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-sm font-medium"
                  :class="getTrapStatusClass(trap.status)"
                >
                  <span class="h-2 w-2 rounded-full" :class="getTrapStatusDotClass(trap.status)"></span>
                  {{ TRAP_STATUS_LABELS[trap.status] }}
                </span>
              </td>
              <td class="px-6 py-5">
                <router-link
                  :to="`/gateways/${trap.gateway_id}`"
                  class="text-brand-500 hover:text-brand-600"
                >
                  {{ getGatewayName(trap.gateway_id) }}
                </router-link>
              </td>
              <td class="px-6 py-5">
                <p class="text-gray-800 dark:text-white">{{ trap.total_catches }}</p>
              </td>
              <td class="px-6 py-5">
                <div class="flex items-center gap-2">
                  <span
                    class="text-gray-800 dark:text-white"
                    :class="{ 'text-error-500': trap.is_low_battery }"
                  >
                    {{ trap.battery_level }}%
                  </span>
                  <span
                    v-if="trap.is_low_battery"
                    class="text-xs text-error-500"
                  >
                    (низкий)
                  </span>
                </div>
              </td>
              <td class="px-6 py-5">
                <p class="text-gray-800 dark:text-white">
                  {{ trap.last_event_at ? formatRelativeTime(trap.last_event_at) : 'Нет событий' }}
                </p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <trap-form-modal
      :is-open="showTrapModal"
      :gateways="facility.gateways"
      @close="closeTrapModal"
      @success="handleTrapSuccess"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import TrapFormModal from '@/components/pestcontrol/forms/TrapFormModal.vue'
import type { FacilityWithGateways } from '@/types/facility.types'
import type { Trap } from '@/types/trap.types'
import { trapsService } from '@/services/traps.service'
import { TRAP_TYPE_LABELS, TRAP_STATUS_LABELS } from '@/constants/labels'
import { formatRelativeTime } from '@/utils/dateFormat'

interface Props {
  facility: FacilityWithGateways
}

const props = defineProps<Props>()

const emit = defineEmits<{
  trapCountUpdated: [count: number]
}>()

const traps = ref<Trap[]>([])
const loading = ref(false)
const showTrapModal = ref(false)

const fetchTraps = async () => {
  loading.value = true
  try {
    // Get all gateway IDs from this facility
    const gatewayIds = props.facility.gateways.map(g => g.id)

    if (gatewayIds.length === 0) {
      traps.value = []
      emit('trapCountUpdated', 0)
      return
    }

    // Fetch all traps
    const allTraps = await trapsService.getAll()

    // Filter traps that belong to gateways in this facility
    traps.value = allTraps.filter(trap => gatewayIds.includes(trap.gateway_id))

    // Emit trap count to parent
    emit('trapCountUpdated', traps.value.length)
  } catch (error) {
    console.error('Error fetching traps:', error)
    alert('Ошибка при загрузке ловушек')
  } finally {
    loading.value = false
  }
}

const handleAddTrap = () => {
  if (props.facility.gateways.length === 0) {
    alert('Сначала добавьте шлюз к этому объекту')
    return
  }
  showTrapModal.value = true
}

const closeTrapModal = () => {
  showTrapModal.value = false
}

const handleTrapSuccess = () => {
  fetchTraps()
}

const getGatewayName = (gatewayId: string) => {
  const gateway = props.facility.gateways.find(g => g.id === gatewayId)
  return gateway?.name || 'Unknown'
}

const getTrapStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-50 text-success-700 dark:bg-success-900/20 dark:text-success-400',
    inactive: 'bg-gray-50 text-gray-700 dark:bg-gray-900/20 dark:text-gray-400',
    maintenance: 'bg-warning-50 text-warning-700 dark:bg-warning-900/20 dark:text-warning-400',
    faulty: 'bg-error-50 text-error-700 dark:bg-error-900/20 dark:text-error-400',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

const getTrapStatusDotClass = (status: string) => {
  const classes = {
    active: 'bg-success-500',
    inactive: 'bg-gray-500',
    maintenance: 'bg-warning-500',
    faulty: 'bg-error-500',
  }
  return classes[status as keyof typeof classes] || classes.inactive
}

onMounted(() => {
  fetchTraps()
})
</script>
