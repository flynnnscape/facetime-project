<script setup lang="ts">
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';

const page = usePage();

const breadcrumbs = [{ title: 'Dashboard', href: '/dashboard/admin' }];
</script>

<template>
    <Head title="Admin Dashboard" />

    <AppSidebarLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <div>
                <h1 class="text-2xl font-semibold">Admin Dashboard</h1>
                <p class="text-sm text-muted-foreground">
                    System overview and administration
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-xl border bg-white p-4 shadow-sm">
                    <h3 class="text-sm font-medium text-muted-foreground">
                        Total Users
                    </h3>
                    <div class="mt-2 text-2xl font-semibold">—</div>
                </div>

                <div class="rounded-xl border bg-white p-4 shadow-sm">
                    <h3 class="text-sm font-medium text-muted-foreground">
                        Active Employees
                    </h3>
                    <div class="mt-2 text-2xl font-semibold">—</div>
                </div>

                <div class="rounded-xl border bg-white p-4 shadow-sm">
                    <h3 class="text-sm font-medium text-muted-foreground">
                        Pending Attendance
                    </h3>
                    <div class="mt-2 text-2xl font-semibold">—</div>
                </div>
            </div>
        </div>
    </AppSidebarLayout>
</template>
