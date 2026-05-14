import { ref, readonly } from 'vue'
import type { TrapEvent } from '@/types/event.types'

export interface EventNotificationItem {
  id: string
  event: TrapEvent
  trapName?: string
  createdAt: number
}

const AUTO_DISMISS_MS = 6000

const notifications = ref<EventNotificationItem[]>([])

export function useEventNotifications() {
  const showEventNotification = (
    event: TrapEvent,
    options?: { trapName?: string; autoDismissMs?: number }
  ) => {
    const id = `evt-${Date.now()}-${Math.random().toString(36).slice(2, 9)}`
    const item: EventNotificationItem = {
      id,
      event,
      trapName: options?.trapName,
      createdAt: Date.now(),
    }
    notifications.value = [...notifications.value, item]

    const ms = options?.autoDismissMs ?? AUTO_DISMISS_MS
    if (ms > 0) {
      setTimeout(() => {
        notifications.value = notifications.value.filter((n) => n.id !== id)
      }, ms)
    }
  }

  const removeNotification = (id: string) => {
    notifications.value = notifications.value.filter((n) => n.id !== id)
  }

  return {
    notifications: readonly(notifications),
    showEventNotification,
    removeNotification,
  }
}
