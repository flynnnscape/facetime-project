<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { onBeforeUnmount, ref, computed } from 'vue'
import DeleteUser from '@/components/DeleteUser.vue'
import Heading from '@/components/Heading.vue'
import InputError from '@/components/InputError.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import AppLayout from '@/layouts/AppLayout.vue'
import SettingsLayout from '@/layouts/settings/Layout.vue'
import type { BreadcrumbItem } from '@/types'

type Props = { mustVerifyEmail: boolean; status?: string }
const props = defineProps<Props>()

const breadcrumbItems: BreadcrumbItem[] = [{ title: 'Profile settings', href: '/settings/profile' }]

const page = usePage()
const user = computed(() => (page.props.auth as any).user)

const profileForm = useForm({
  name: user.value?.name ?? '',
  email: user.value?.email ?? '',
})

const avatarForm = useForm<{ avatar: File | null }>({
  avatar: null,
})

const previewUrl = ref<string | null>(null)

function setPreview(file: File | null) {
  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value)
  previewUrl.value = file ? URL.createObjectURL(file) : null
}

function onAvatarInput(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  avatarForm.avatar = file
  setPreview(file)
  avatarForm.clearErrors()
}

onBeforeUnmount(() => setPreview(null))

function submitProfile() {
  profileForm.patch('/settings/profile', { preserveScroll: true })
}

function submitAvatar() {
  if (!avatarForm.avatar) {
    avatarForm.setError('avatar', 'Please select an image first.')
    return
  }

  avatarForm.post('/settings/profile/avatar', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      avatarForm.reset('avatar')
      setPreview(null)
    },
  })
}

const avatarSrc = computed(() => previewUrl.value || user.value?.avatar || null)
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbItems">
    <Head title="Profile settings" />

    <SettingsLayout>
      <div class="flex flex-col space-y-6">
        <Heading
          variant="small"
          title="Profile information"
          description="Update your name, email address, and avatar"
        />

        <!-- AVATAR -->
        <form @submit.prevent="submitAvatar" class="space-y-3" enctype="multipart/form-data">
          <div class="grid gap-2">
            <Label for="avatar">Avatar</Label>

            <div class="flex items-center gap-4">
              <img
                v-if="avatarSrc"
                :src="avatarSrc"
                class="h-14 w-14 rounded-lg border object-cover"
                alt="Avatar"
              />
              <div
                v-else
                class="flex h-14 w-14 items-center justify-center rounded-lg border text-xs text-muted-foreground"
              >
                No avatar
              </div>

              <input
                id="avatar"
                name="avatar"
                type="file"
                accept="image/png,image/jpeg,image/webp"
                class="block w-full text-sm"
                @change="onAvatarInput"
              />
            </div>

            <InputError class="mt-2" :message="avatarForm.errors.avatar" />
            <p class="text-xs text-muted-foreground">PNG/JPG/WEBP up to 2MB.</p>

            <div class="flex items-center gap-4">
              <Button type="submit" size="sm" :disabled="avatarForm.processing || !avatarForm.avatar">
                {{ avatarForm.processing ? 'Saving...' : 'Save Avatar' }}
              </Button>

              <p v-if="avatarForm.recentlySuccessful" class="text-sm text-neutral-600">
                Avatar saved.
              </p>
            </div>
          </div>
        </form>

        <!-- PROFILE -->
        <form @submit.prevent="submitProfile" class="space-y-6">
          <div class="grid gap-2">
            <Label for="name">Name</Label>
            <Input id="name" v-model="profileForm.name" required autocomplete="name" />
            <InputError class="mt-2" :message="profileForm.errors.name" />
          </div>

          <div class="grid gap-2">
            <Label for="email">Email address</Label>
            <Input id="email" type="email" v-model="profileForm.email" required autocomplete="username" />
            <InputError class="mt-2" :message="profileForm.errors.email" />
          </div>

          <div v-if="props.mustVerifyEmail && !user?.email_verified_at">
            <p class="-mt-4 text-sm text-muted-foreground">
              Your email address is unverified.
              <Link
                href="/email/verification-notification"
                as="button"
                class="text-foreground underline underline-offset-4"
              >
                Click here to resend the verification email.
              </Link>
            </p>

            <div v-if="props.status === 'verification-link-sent'" class="mt-2 text-sm font-medium text-green-600">
              A new verification link has been sent to your email address.
            </div>
          </div>

          <div class="flex items-center gap-4">
            <Button type="submit" :disabled="profileForm.processing">
              {{ profileForm.processing ? 'Saving...' : 'Save' }}
            </Button>
            <p v-if="profileForm.recentlySuccessful" class="text-sm text-neutral-600">Saved.</p>
          </div>
        </form>
      </div>

      <DeleteUser />
    </SettingsLayout>
  </AppLayout>
</template>
