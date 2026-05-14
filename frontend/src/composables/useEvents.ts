import { ref } from 'vue'
import { eventsService } from '@/services/events.service'
import type { TrapEvent, EventFilters, TimeSeriesData } from '@/types/event.types'

export function useEvents() {
  const events = ref<TrapEvent[]>([])
  const timeSeriesData = ref<TimeSeriesData | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchEvents = async (filters?: EventFilters) => {
    loading.value = true
    error.value = null
    try {
      events.value = await eventsService.getAll(filters)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки событий'
    } finally {
      loading.value = false
    }
  }

  const fetchEventsByTrapId = async (
    trapId: string,
    filters?: Omit<EventFilters, 'trap_id'>,
  ) => {
    loading.value = true
    error.value = null
    try {
      events.value = await eventsService.getByTrapId(trapId, filters)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки событий ловушки'
    } finally {
      loading.value = false
    }
  }

  const fetchTimeSeriesData = async (startDate: string, endDate: string) => {
    loading.value = true
    error.value = null
    try {
      timeSeriesData.value = await eventsService.getTimeSeriesData(startDate, endDate)
    } catch (e: any) {
      error.value = e.message || 'Ошибка загрузки данных временного ряда'
    } finally {
      loading.value = false
    }
  }

  return {
    events,
    timeSeriesData,
    loading,
    error,
    fetchEvents,
    fetchEventsByTrapId,
    fetchTimeSeriesData,
  }
}
