<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import type { AppPageProps } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';

/* ---- TYPES ---- */
interface Attendance {
    id: number;
    date: string;
    time_in: string | null;
    time_out: string | null;
    total_hours: number | null;
    status: 'present' | 'late' | 'absent' | 'on_leave';
}

/* ---- PAGE ---- */
const page = usePage<
    AppPageProps<{
        attendance: Attendance | null;
    }>
>();

const attendance = computed(() => page.props.attendance);

const hasTimedIn = computed(() => !!attendance.value?.time_in);
const hasTimedOut = computed(() => !!attendance.value?.time_out);

/* ---- ACTIONS ---- */
function timeIn() {
    console.log('TIME IN CLICKED');
    router.post(route('attendance.timeIn'));
}

function timeOut() {
    router.post(route('attendance.timeOut'), {}, { preserveScroll: true });
}
</script>

<template>
    <Head title="Employee Dashboard" />

    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold">Attendance Dashboard</h1>
                <p class="text-gray-600">Track your daily attendance</p>
            </div>

            <!-- Status Cards -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Status</p>
                    <p
                        class="mt-2 text-xl font-semibold"
                        :class="{
                            'text-green-600': attendance?.status === 'present',
                            'text-red-600': attendance?.status === 'late',
                        }"
                    >
                        {{ attendance?.status ?? 'Not Timed In' }}
                    </p>
                </div>

                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Time In</p>
                    <p class="mt-2 text-xl font-semibold">
                        {{ attendance?.time_in ?? '--:--' }}
                    </p>
                </div>

                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Time Out</p>
                    <p class="mt-2 text-xl font-semibold">
                        {{ attendance?.time_out ?? '--:--' }}
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4">
                <button
                    type="button"
                    onclick="alert('RAW CLICK')"
                    class="rounded-lg bg-green-600 px-6 py-3 font-semibold text-white"
                >
                    Time In (RAW)
                </button>

                <button
                    type="button"
                    @click="timeOut"
                    :disabled="!hasTimedIn || hasTimedOut"
                    class="rounded-lg bg-red-600 px-6 py-3 font-semibold text-white disabled:opacity-50"
                >
                    Time Out
                </button>
            </div>
        </div>
    </AppLayout>
</template>
