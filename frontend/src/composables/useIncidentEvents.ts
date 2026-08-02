import { ref } from 'vue'
import { incidentEventsService } from '@/services/incident-events.service'
import type { IncidentEvent, IncidentEventFilters, IncidentStat } from '@/types/incident-event.types'

export function useIncidentEvents() {
  const events = ref<IncidentEvent[]>([])
  const stats = ref<IncidentStat[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchEvents = async (filters?: IncidentEventFilters) => {
    loading.value = true
    error.value = null
    try {
      events.value = await incidentEventsService.getAll(filters)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки инцидентов'
    } finally {
      loading.value = false
    }
  }

  const fetchEventsBySensorNodeId = async (
    sensorNodeId: string,
    filters?: Omit<IncidentEventFilters, 'sensor_node_id'>,
  ) => {
    loading.value = true
    error.value = null
    try {
      events.value = await incidentEventsService.getBySensorNodeId(sensorNodeId, filters)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки инцидентов узла'
    } finally {
      loading.value = false
    }
  }

  const fetchStatsBySensorNodeId = async (sensorNodeId: string) => {
    loading.value = true
    error.value = null
    try {
      stats.value = await incidentEventsService.getStatsBySensorNodeId(sensorNodeId)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки статистики инцидентов'
    } finally {
      loading.value = false
    }
  }

  return {
    events,
    stats,
    loading,
    error,
    fetchEvents,
    fetchEventsBySensorNodeId,
    fetchStatsBySensorNodeId,
  }
}
