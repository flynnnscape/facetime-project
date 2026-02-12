<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar'
import type { User } from '@/types'

type Props = { user: User }
const props = defineProps<Props>()

const DEFAULT_AVATAR = '/Images/default.png'
const failed = ref(false)

watch(
  () => props.user.avatar,
  () => {
    failed.value = false
  }
)

const avatarSrc = computed(() => {
  const a = (props.user.avatar ?? '').trim()

  if (failed.value) return DEFAULT_AVATAR
  if (!a) return DEFAULT_AVATAR

  // already a full/absolute url
  if (a.startsWith('http') || a.startsWith('/')) return a

  // stored as "avatars/xxx.webp"
  return `/storage/${a}`
})

function onError() {
  failed.value = true
}
</script>

<template>
  <Avatar class="h-8 w-8 overflow-hidden rounded-lg">
    <!-- always render image so default shows -->
    <AvatarImage :src="avatarSrc" :alt="props.user.name" @error="onError" />

    <!-- only shows if EVEN default.png fails -->
    <AvatarFallback class="rounded-lg text-black dark:text-white">
      ?
    </AvatarFallback>
  </Avatar>
</template>
