<script setup lang="ts">
import { ref, watch } from 'vue'
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import { useInitials } from '@/composables/useInitials'
import type { User } from '@/types'

type Props = {
  user: User
  showEmail?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  showEmail: false,
})

const { getInitials } = useInitials()

// fallback image from public folder
const defaultAvatar = '/Images/default.png'

// reactive avatar
const avatarUrl = ref<string>(props.user.avatar || defaultAvatar)

// if user.avatar changes dynamically
watch(
  () => props.user.avatar,
  (newAvatar) => {
    avatarUrl.value = newAvatar || defaultAvatar
  }
)

// if image fails to load
function handleError() {
  avatarUrl.value = defaultAvatar
}
</script>

<template>
  <Avatar class="h-8 w-8 overflow-hidden rounded-lg">
    <AvatarImage
      :src="avatarUrl"
      :alt="props.user.name"
      @error="handleError"
    />
    <AvatarFallback class="rounded-lg text-black dark:text-white">
      {{ getInitials(props.user.name) }}
    </AvatarFallback>
  </Avatar>

  <div class="grid flex-1 text-left text-sm leading-tight">
    <span class="truncate font-medium">
      {{ props.user.name }}
    </span>

    <span
      v-if="props.showEmail"
      class="truncate text-xs text-muted-foreground"
    >
      {{ props.user.email }}
    </span>
  </div>
</template>
