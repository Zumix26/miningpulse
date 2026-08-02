import { ref } from 'vue'
import { websocketService } from '@/services/websocket.service'
import { useEventNotifications } from './useEventNotifications'
import type { IncidentEvent } from '@/types/incident-event.types'

export function useWebSocket() {
  const { showEventNotification } = useEventNotifications()
  const unsubscribeRef = ref<(() => void) | null>(null)

  const handleIncidentEvent = (event: IncidentEvent) => {
    // Получаем название узла из события, если оно есть
    const nodeName = event.sensor_node?.name || undefined
    showEventNotification(event, { nodeName })
  }

  const connect = () => {
    // Подписываемся на события
    unsubscribeRef.value = websocketService.onEvent(handleIncidentEvent)

    // Подключаемся к WebSocket
    websocketService.connect()
  }

  const disconnect = () => {
    // Отписываемся от событий
    if (unsubscribeRef.value) {
      unsubscribeRef.value()
      unsubscribeRef.value = null
    }
    // Отключаемся от WebSocket
    websocketService.disconnect()
  }

  return {
    connect,
    disconnect,
    isConnected: () => websocketService.isConnected(),
  }
}
