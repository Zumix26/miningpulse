<template>
  <ThemeProvider>
    <SidebarProvider>
      <RouterView />
      <EventNotificationToasts />
    </SidebarProvider>
  </ThemeProvider>
</template>

<script setup lang="ts">
import { onMounted, onUnmounted } from 'vue'
import ThemeProvider from './components/layout/ThemeProvider.vue'
import SidebarProvider from './components/layout/SidebarProvider.vue'
import EventNotificationToasts from '@/components/pestcontrol/EventNotificationToasts.vue'
import { useWebSocket } from '@/composables/useWebSocket'

const { connect, disconnect } = useWebSocket()

onMounted(() => {
  connect()
})

onUnmounted(() => {
  disconnect()
})
</script>
