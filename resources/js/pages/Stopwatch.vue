<script setup lang="ts">
// Stopwatch page with start/stop/lap timer functionality using Vue 3 Composition API
// Displays time in MM:SS.ms format, iOS-style controls, and lap tracking table
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

// Track individual lap splits: lap number, cumulative time, and time since last lap
interface Lap {
    number: number;
    totalTime: number;
    lapTime: number;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Stopwatch',
        href: '/stopwatch',
    },
];

// State: running status, elapsed milliseconds, and recorded laps
const isRunning = ref(false);
const elapsedTime = ref(0);
const laps = ref<Lap[]>([]);
let intervalId: number | null = null;

// Convert milliseconds to MM:SS.ms display format
const formatTime = (ms: number): string => {
    const totalSeconds = Math.floor(ms / 1000);
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = totalSeconds % 60;
    const milliseconds = Math.floor((ms % 1000) / 10);

    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}.${String(milliseconds).padStart(2, '0')}`;
};

// Reactive display time formatted for the UI
const displayTime = computed(() => formatTime(elapsedTime.value));

// Begin timing: increment elapsedTime every 10ms
const start = () => {
    if (isRunning.value) return;
    isRunning.value = true;

    intervalId = window.setInterval(() => {
        elapsedTime.value += 10;
    }, 10); // 10ms interval for smooth millisecond precision
};

// Pause timing and clear the interval
const stop = () => {
    if (!isRunning.value) return;
    isRunning.value = false;

    if (intervalId !== null) {
        clearInterval(intervalId);
        intervalId = null;
    }
};

// Stop timer and clear all state (time and laps)
const reset = () => {
    stop();
    elapsedTime.value = 0;
    laps.value = [];
};

// Record current lap: calculate split time (elapsed - previous total) and add to table
const addLap = () => {
    if (!isRunning.value) return;

    const previousTotal = laps.value.length > 0 ? laps.value[laps.value.length - 1].totalTime : 0;
    const lapTime = elapsedTime.value - previousTotal;

    laps.value.push({
        number: laps.value.length + 1,
        totalTime: elapsedTime.value,
        lapTime,
    });
};

// Cleanup: clear timer interval when component unmounts to prevent memory leaks
onBeforeUnmount(() => {
    if (intervalId !== null) {
        clearInterval(intervalId);
    }
});
</script>

<template>
    <Head title="Stopwatch" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <Card>
                <CardHeader>
                    <CardTitle>Stopwatch</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="flex flex-col items-center gap-8">
                        <!-- Timer Display -->
                        <div class="text-6xl font-mono font-bold tracking-wider">
                            {{ displayTime }}
                        </div>

                        <!-- Controls -->
                        <div class="flex gap-4">
                            <template v-if="isRunning">
                                <Button @click="stop" size="lg" variant="destructive">
                                    Stop
                                </Button>
                                <Button @click="addLap" size="lg" variant="outline">
                                    Lap
                                </Button>
                            </template>
                            <template v-else>
                                <Button @click="reset" size="lg" variant="outline" :disabled="elapsedTime === 0">
                                    Reset
                                </Button>
                                <Button @click="start" size="lg">
                                    Start
                                </Button>
                            </template>
                        </div>

                        <!-- Laps Table -->
                        <div v-if="laps.length > 0" class="w-full mt-8">
                            <h3 class="text-lg font-semibold mb-4">Laps</h3>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="border-b">
                                        <tr>
                                            <th class="text-left py-2 px-4">Lap</th>
                                            <th class="text-right py-2 px-4">Lap Time</th>
                                            <th class="text-right py-2 px-4">Total Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="lap in laps" :key="lap.number" class="border-b hover:bg-muted">
                                            <td class="py-2 px-4">{{ lap.number }}</td>
                                            <td class="text-right py-2 px-4">{{ formatTime(lap.lapTime) }}</td>
                                            <td class="text-right py-2 px-4">{{ formatTime(lap.totalTime) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
