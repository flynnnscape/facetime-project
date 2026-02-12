<script setup lang="ts">
defineProps<{
  show: boolean
  userName: string
  active: boolean
}>()

const emit = defineEmits<{
  (e: 'confirm'): void
  (e: 'close'): void
}>()
</script>


<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
    <div class="w-full max-w-sm rounded-xl bg-white">
      <div class="border-b px-6 py-4 font-semibold">
        {{ active ? 'Deactivate User' : 'Activate User' }}
      </div>

      <div class="px-6 py-4 text-sm">
        Are you sure you want to {{ active ? 'deactivate' : 'activate' }}
        <strong>{{ userName }}</strong>?
      </div>

      <div class="flex justify-end gap-3 border-t px-6 py-4">
        <button @click="emit('close')">Cancel</button>
        <button
          @click="emit('confirm')"
          :class="active ? 'bg-red-600' : 'bg-green-600'"
          class="px-4 py-2 text-white"
        >
          {{ active ? 'Deactivate' : 'Activate' }}
        </button>
      </div>
    </div>
  </div>
</template>
