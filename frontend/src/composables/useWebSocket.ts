import { ref, onMounted, onUnmounted } from 'vue'
import { websocketService } from '@/services/websocket.service'
import { useEventNotifications } from './useEventNotifications'
import type { TrapEvent } from '@/types/event.types'

export function useWebSocket() {
  const { showEventNotification } = useEventNotifications()
  const unsubscribeRef = ref<(() => void) | null>(null)

  const handleTrapEvent = (event: TrapEvent) => {
    // Получаем название ловушки из события, если оно есть
    const trapName = (event as any).trap?.name || undefined
    showEventNotification(event, { trapName })
  }

  const connect = () => {
    // Подписываемся на события
    unsubscribeRef.value = websocketService.onEvent(handleTrapEvent)
    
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
