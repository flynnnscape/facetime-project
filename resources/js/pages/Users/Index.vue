<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import UserAvatar from '@/components/UserAvatar.vue'
import { useAcl } from '@/composables/useAcl'
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue'
import type { BreadcrumbItem, User } from '@/types'

import ConfirmModal from './Confirm.vue'
import CreateUserModal from './Create.vue'
import EditUserModal from './Edit.vue'

const { can } = useAcl()

type UserRow = User & {
  created_at_raw?: number
}

const { users, roles } = defineProps<{
  users: UserRow[]
  roles: string[]
}>()

const showCreateModal = ref(false)
const showConfirmModal = ref(false)
const showEditUserModal = ref(false)

const selectedUserForEdit = ref<{
  id: number
  name: string
  email: string
  roles: string[]
} | null>(null)

const selectedUser = ref<UserRow | null>(null)

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Users', href: '/users' },
]

// ✅ Filters
const search = ref('')
const roleFilter = ref<string>('all')
const statusFilter = ref<'all' | 'active' | 'inactive'>('all')
const sortBy = ref<'created_at' | 'name'>('created_at')
const sortDir = ref<'asc' | 'desc'>('desc')

// ✅ Computed filtered list
const filteredUsers = computed(() => {
  const q = search.value.trim().toLowerCase()

  let list = users.filter((u) => {
    const matchesSearch =
      !q ||
      (u.name ?? '').toLowerCase().includes(q) ||
      (u.email ?? '').toLowerCase().includes(q)

    const matchesRole =
      roleFilter.value === 'all' || (u.roles ?? []).includes(roleFilter.value)

    const matchesStatus =
      statusFilter.value === 'all' ||
      (statusFilter.value === 'active' ? !!u.is_active : !u.is_active)

    return matchesSearch && matchesRole && matchesStatus
  })

  list = list.sort((a, b) => {
    let va: string | number = ''
    let vb: string | number = ''

    if (sortBy.value === 'name') {
      va = (a.name ?? '').toLowerCase()
      vb = (b.name ?? '').toLowerCase()
    } else {
      // Prefer backend timestamp if available
      va = a.created_at_raw ?? a.id
      vb = b.created_at_raw ?? b.id
    }

    if (va < vb) return sortDir.value === 'asc' ? -1 : 1
    if (va > vb) return sortDir.value === 'asc' ? 1 : -1
    return 0
  })

  return list
})

const totalCount = computed(() => users.length)
const shownCount = computed(() => filteredUsers.value.length)

function resetFilters() {
  search.value = ''
  roleFilter.value = 'all'
  statusFilter.value = 'all'
  sortBy.value = 'created_at'
  sortDir.value = 'desc'
}

function openEditUser(user: UserRow) {
  selectedUserForEdit.value = {
    id: user.id,
    name: user.name,
    email: user.email,
    roles: [...(user.roles ?? [])],
  }

  showEditUserModal.value = true
}

function openConfirm(user: UserRow) {
  selectedUser.value = user
  showConfirmModal.value = true
}

function confirmToggle() {
  if (!selectedUser.value) return

  router.patch(`/users/${selectedUser.value.id}/toggle`, {}, {
    preserveScroll: true,
    onSuccess: () => {
      showConfirmModal.value = false
      selectedUser.value = null
    },
  })
}
</script>

<template>
  <Head title="Users" />

  <AppSidebarLayout :breadcrumbs="breadcrumbs">
    <!-- header -->
    <div class="flex flex-col gap-3 p-6 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-semibold tracking-tight">Users</h1>
        <p class="mt-2 text-sm text-muted-foreground">
          Manage system users, roles, and access
        </p>
        <p class="mt-1 text-xs text-muted-foreground">
          Showing {{ shownCount }} of {{ totalCount }}
        </p>
      </div>

      <button
        v-if="can('create_users')"
        @click="showCreateModal = true"
        class="rounded-md bg-primary px-4 py-2 text-sm font-medium text-white"
      >
        + Add User
      </button>
    </div>

    <!-- Table -->
    <div class="p-4">
      <div class="overflow-hidden rounded-2xl border bg-white shadow-sm">
        <!-- Filters -->
        <div class="flex flex-col gap-3 border-b p-4 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <input
              v-model="search"
              placeholder="Search name or email..."
              class="w-full rounded-md border px-3 py-2 text-sm sm:w-72"
            />

            <select
              v-model="roleFilter"
              class="w-full rounded-md border px-3 py-2 text-sm sm:w-52"
            >
              <option value="all">All roles</option>
              <option v-for="r in roles" :key="r" :value="r">
                {{ r.replace('_', ' ') }}
              </option>
            </select>

            <select
              v-model="statusFilter"
              class="w-full rounded-md border px-3 py-2 text-sm sm:w-40"
            >
              <option value="all">All status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <select v-model="sortBy" class="w-full rounded-md border px-3 py-2 text-sm sm:w-44">
              <option value="created_at">Sort by date</option>
              <option value="name">Sort by name</option>
            </select>

            <button
              @click="sortDir = sortDir === 'asc' ? 'desc' : 'asc'"
              class="w-full rounded-md border px-3 py-2 text-sm sm:w-auto"
            >
              {{ sortDir === 'asc' ? 'Asc' : 'Desc' }}
            </button>

            <button
              @click="resetFilters"
              class="w-full rounded-md border px-3 py-2 text-sm sm:w-auto"
            >
              Reset
            </button>
          </div>
        </div>

        <table class="w-full text-sm">
          <thead class="bg-muted/50">
            <tr>
              <th class="px-6 py-3 text-left">User</th>
              <th class="px-6 py-3 text-left">Roles</th>
              <th class="px-6 py-3">Status</th>
              <th class="px-6 py-3">Created</th>
              <th v-if="can('edit_users')" class="px-6 py-3 text-center">Action</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="user in filteredUsers"
              :key="user.id"
              class="border-t hover:bg-muted/30"
            >
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <!-- users avatar -->
                  <UserAvatar :user="user" />
                  <div>
                    <div class="font-medium">{{ user.name }}</div>
                    <div class="text-xs text-muted-foreground">
                      {{ user.email }}
                    </div>
                  </div>
                </div>
              </td>

              <td class="px-6 py-4">
                <span
                  v-for="role in user.roles"
                  :key="role"
                  class="mr-1 inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs capitalize"
                >
                  {{ role.replace('_', ' ') }}
                </span>
              </td>

              <td class="px-6 py-4 text-center">
                <span
                  :class="user.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                  class="rounded-full px-3 py-1 text-xs"
                >
                  {{ user.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>

              <td class="px-6 py-4 text-center text-muted-foreground">
                {{ user.created_at }}
              </td>

              <td v-if="can('edit_users')" class="px-6 py-4 text-center">
                <button @click="openEditUser(user)" class="text-primary">Edit</button>
                <span class="mx-2 text-muted-foreground">|</span>
                <button @click="openConfirm(user)" class="text-primary">
                  {{ user.is_active ? 'Deactivate' : 'Activate' }}
                </button>
              </td>
            </tr>

            <tr v-if="filteredUsers.length === 0">
              <td colspan="5" class="py-16 text-center text-muted-foreground">
                No users match your filters.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modals -->
    <CreateUserModal
      :show="showCreateModal"
      :roles="roles"
      @close="showCreateModal = false"
    />

    <EditUserModal
      :show="showEditUserModal"
      :user="selectedUserForEdit"
      :roles="roles"
      @close="showEditUserModal = false"
    />

    <ConfirmModal
      :show="showConfirmModal"
      :user-name="selectedUser?.name ?? ''"
      :active="selectedUser?.is_active ?? false"
      @close="showConfirmModal = false"
      @confirm="confirmToggle"
    />
  </AppSidebarLayout>
</template>
