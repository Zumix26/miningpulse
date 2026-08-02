import Echo from 'laravel-echo'
import Pusher from 'pusher-js'
import type { IncidentEvent } from '@/types/incident-event.types'

export type WebSocketEventCallback = (event: IncidentEvent) => void

class WebSocketService {
  private echo: Echo | null = null
  private eventCallbacks: Set<WebSocketEventCallback> = new Set()

  connect(): void {
    if (this.echo) return

      ;(window as any).Pusher = Pusher

    this.echo = new Echo({
      broadcaster: 'reverb',
      key: import.meta.env.VITE_REVERB_APP_KEY,
      wsHost: import.meta.env.VITE_REVERB_HOST,
      wsPort: import.meta.env.VITE_REVERB_PORT,
      forceTLS: false,
      enabledTransports: ['ws'],
    })

    this.echo.channel('farm-events').listen('.incident.detected', (data: any) => {
      const event: IncidentEvent = data.event ?? data
      this.notifyEventCallbacks(event)
    })

    // Добавь сюда:
    this.echo.connector.pusher.connection.bind('connected', () => {
      console.log('Pusher connected!')
    })
    this.echo.connector.pusher.connection.bind('error', (err: any) => {
      console.error('Pusher error:', err)
    })

    console.log('Echo connected to Reverb')
  }

  disconnect(): void {
    if (this.echo) {
      this.echo.disconnect()
      this.echo = null
    }
  }

  onEvent(callback: WebSocketEventCallback): () => void {
    this.eventCallbacks.add(callback)
    return () => {
      this.eventCallbacks.delete(callback)
    }
  }

  private notifyEventCallbacks(event: IncidentEvent): void {
    this.eventCallbacks.forEach((callback) => {
      try {
        callback(event)
      } catch (error) {
        console.error('Error in WebSocket event callback:', error)
      }
    })
  }

  isConnected(): boolean {
    return this.echo !== null
  }
}

export const websocketService = new WebSocketService()
