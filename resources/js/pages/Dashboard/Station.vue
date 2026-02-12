<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import axios from 'axios';
import { onMounted, onUnmounted, ref } from 'vue';

const VIDEO_URL = 'http://127.0.0.1:8001/video-feed';
const STATUS_URL = 'http://127.0.0.1:8001/status';

const status = ref<'idle' | 'time_in' | 'time_out' | 'unknown' | 'error'>(
    'idle',
);
const message = ref('Ready');

const lastStatus = ref<string>('idle');
let intervalId: number | null = null;

// AUDIO
const beep = new Audio('/sounds/beep.mp3');
const success = new Audio('/sounds/success.mp3');
const errorSound = new Audio('/sounds/error.mp3');

async function fetchStatus() {
    try {
        const res = await axios.get(STATUS_URL);

        const newStatus = res.data.status;
        const newMessage = res.data.message;

        // ONLY react if status changed
        if (newStatus !== lastStatus.value) {
            if (newStatus === 'time_in' || newStatus === 'time_out') {
                success.play();
            } else if (newStatus === 'unknown') {
                beep.play();
            } else if (newStatus === 'error') {
                errorSound.play();
            }

            lastStatus.value = newStatus;
        }

        status.value = newStatus;
        message.value = newMessage;
    } catch {
        if (lastStatus.value !== 'error') {
            errorSound.play();
        }

        status.value = 'error';
        message.value = 'Connection error';
        lastStatus.value = 'error';
    }
}

onMounted(() => {
    fetchStatus();

    // ✅ slower polling = smoother UI
    intervalId = window.setInterval(fetchStatus, 1200);
});

onUnmounted(() => {
    if (intervalId) {
        clearInterval(intervalId);
    }
});
</script>

<template>
    <AppLayout>
        <div class="station">
            <img :src="VIDEO_URL" class="camera" />

            <div class="overlay">
                <div class="status" :class="status">
                    {{ message }}
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.station {
    position: fixed;
    inset: 0;
    background: black;
}

.camera {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    padding-bottom: 40px;
}

.status {
    padding: 20px 40px;
    font-size: 2rem;
    font-weight: bold;
    border-radius: 14px;
    color: white;
    transition: background 0.25s ease;
}

.status.idle {
    background: rgba(0, 0, 0, 0.6);
}
.status.time_in {
    background: rgba(0, 160, 80, 0.9);
}
.status.time_out {
    background: rgba(0, 120, 200, 0.9);
}
.status.unknown {
    background: rgba(200, 140, 0, 0.9);
}
.status.error {
    background: rgba(200, 40, 40, 0.9);
}
</style>
