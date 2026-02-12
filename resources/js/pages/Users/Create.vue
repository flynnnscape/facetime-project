<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

// Fixed: Assign to const first
const props = defineProps<{ 
  show: boolean
  roles: string[] 
}>()

const emit = defineEmits<{
  close: []
}>()

const form = useForm({
  name: '',
  email: '',
  password: '',
  role: '',
})

function submit() {
  if (!form.role) {
    alert('Please select a role')
    return
  }

  form.post('/users', {
    preserveScroll: true,
    onSuccess: () => {
      form.reset()
      emit('close')
    },
    onError: (errors) => console.error(errors),
  })
}


function closeModal() {
  form.reset()
  form.clearErrors()
  emit('close')
}
</script>

<template>
  <div v-if="props.show" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
    <div class="w-full max-w-md rounded-xl bg-white shadow-lg">
      <form @submit.prevent="submit" class="px-6 py-4 space-y-4">
        <h2 class="text-xl font-semibold">Create User</h2>
        
        <div>
          <input 
            v-model="form.name" 
            placeholder="Name" 
            class="w-full border rounded px-3 py-2" 
            required
          />
          <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
        </div>

        <div>
          <input 
            v-model="form.email" 
            type="email"
            placeholder="Email" 
            class="w-full border rounded px-3 py-2" 
            required
          />
          <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
        </div>

        <div>
          <input 
            v-model="form.password" 
            type="password" 
            placeholder="Password" 
            class="w-full border rounded px-3 py-2" 
            required
            minlength="8"
          />
          <p v-if="form.errors.password" class="text-red-500 text-xs mt-1">{{ form.errors.password }}</p>
        </div>

        <div>
          <select v-model="form.role" class="w-full border rounded px-3 py-2" required>
            <option disabled value="">Select role</option>
            <option v-for="role in props.roles" :key="role" :value="role">
              {{ role.replace('_', ' ') }}
            </option>
          </select>
          <p v-if="form.errors.role" class="text-red-500 text-xs mt-1">{{ form.errors.role }}</p>
        </div>

        <div class="flex justify-end gap-3 border-t pt-4">
          <button 
            type="button" 
            @click="closeModal"
            class="px-4 py-2 border rounded hover:bg-gray-50"
            :disabled="form.processing"
          >
            Cancel
          </button>
          <button 
            type="submit" 
            class="bg-primary px-4 py-2 text-white rounded hover:bg-primary/90 disabled:opacity-50"
            :disabled="form.processing"
          >
            {{ form.processing ? 'Creating...' : 'Create' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>