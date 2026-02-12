<script setup lang="ts">
import AppSidebarLayout from '@/layouts/app/AppSidebarLayout.vue';
import { Head } from '@inertiajs/vue3';

const breadcrumbs = [{ title: 'Dashboard', href: '/dashboard/manager' }];
</script>

<template>
    <Head title="Manager Dashboard" />

    <AppSidebarLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <div>
                <h1 class="text-2xl font-semibold">Manager Dashboard</h1>
                <p class="text-sm text-muted-foreground">
                    Team attendance and approvals
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-xl border bg-white p-4 shadow-sm">
                    <h3 class="text-sm font-medium text-muted-foreground">
                        Team Members
                    </h3>
                    <div class="mt-2 text-2xl font-semibold">—</div>
                </div>

                <div class="rounded-xl border bg-white p-4 shadow-sm">
                    <h3 class="text-sm font-medium text-muted-foreground">
                        Attendance Requests
                    </h3>
                    <div class="mt-2 text-2xl font-semibold">—</div>
                </div>
            </div>
        </div>
    </AppSidebarLayout>
</template>
