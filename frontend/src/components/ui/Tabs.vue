<template>
  <div class="w-full">
    <!-- Tab Headers -->
    <div class="border-b border-gray-200 dark:border-gray-700">
      <nav class="-mb-px flex space-x-4 overflow-x-auto sm:space-x-8" aria-label="Tabs">
        <button
          v-for="tab in tabs"
          :key="tab.id"
          @click="$emit('update:modelValue', tab.id)"
          :class="[
            'flex-shrink-0 whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors',
            modelValue === tab.id
              ? 'border-brand-500 text-brand-600 dark:text-brand-400'
              : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'
          ]"
        >
          <span class="flex items-center gap-2">
            <component v-if="tab.icon" :is="tab.icon" class="h-5 w-5 flex-shrink-0" />
            <span class="hidden sm:inline">{{ tab.label }}</span>
            <span class="sm:hidden">{{ tab.label.length > 8 ? tab.label.substring(0, 8) + '...' : tab.label }}</span>
            <span
              v-if="tab.badge"
              :class="[
                'ml-1 rounded-full px-2 py-0.5 text-xs font-medium sm:ml-2 sm:px-2.5',
                modelValue === tab.id
                  ? 'bg-brand-100 text-brand-600 dark:bg-brand-900/20 dark:text-brand-400'
                  : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400'
              ]"
            >
              {{ tab.badge }}
            </span>
          </span>
        </button>
      </nav>
    </div>

    <!-- Tab Content -->
    <div class="mt-6">
      <slot />
    </div>
  </div>
</template>

<script setup lang="ts">
export interface Tab {
  id: string
  label: string
  icon?: any
  badge?: string | number
}

interface Props {
  tabs: Tab[]
  modelValue: string
}

defineProps<Props>()

defineEmits<{
  'update:modelValue': [value: string]
}>()
</script>
