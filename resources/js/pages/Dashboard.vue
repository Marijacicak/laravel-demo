<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import VChart from 'vue-echarts';
import { use } from 'echarts/core';
import { BarChart } from 'echarts/charts';
import { GridComponent, TooltipComponent, TitleComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';

use([BarChart, GridComponent, TooltipComponent, TitleComponent, CanvasRenderer]);

interface TaskStats {
    completed: number;
    todo: number;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

const props = defineProps<{
    name?: string;
    taskStats: TaskStats;
}>();

const isDark = ref(false);

onMounted(() => {
    isDark.value = document.documentElement.classList.contains('dark');

    const observer = new MutationObserver(() => {
        isDark.value = document.documentElement.classList.contains('dark');
    });

    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});

const chartOption = computed(() => ({
    tooltip: {
        trigger: 'axis',
        axisPointer: { type: 'shadow' },
        backgroundColor: isDark.value ? 'rgba(0, 0, 0, 0.75)' : 'rgba(255, 255, 255, 0.9)',
        borderColor: isDark.value ? '#444' : '#ccc',
        textStyle: { color: isDark.value ? '#fff' : '#000' },
        formatter: (params: any) => {
            if (Array.isArray(params) && params.length > 0) {
                const param = params[0];
                return `${param.name}: ${param.value}`;
            }
            return '';
        },
    },
    grid: {
        left: '3%',
        right: '4%',
        bottom: '3%',
        top: '5%',
        containLabel: true,
    },
    xAxis: {
        type: 'category',
        data: ['Completed', 'To Do'],
        axisLine: { lineStyle: { color: isDark.value ? '#666' : '#ccc' } },
        axisLabel: { color: isDark.value ? '#ccc' : '#333' },
    },
    yAxis: {
        type: 'value',
        axisLine: { lineStyle: { color: isDark.value ? '#666' : '#ccc' } },
        axisLabel: { color: isDark.value ? '#ccc' : '#333' },
        splitLine: { lineStyle: { color: isDark.value ? '#333' : '#e5e7eb' } },
    },
    series: [
        {
            data: [props.taskStats.completed, props.taskStats.todo],
            type: 'bar',
            itemStyle: {
                color: (params: any) => (params.dataIndex === 0 ? '#22c55e' : '#3b82f6'),
            },
            radius: [8, 8, 0, 0],
        },
    ],
}));
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <div class="flex flex-col h-full p-4">
                        <h3 class="text-lg font-semibold mb-2">Task Overview</h3>
                        <div class="flex-1">
                            <VChart :option="chartOption" autoresize />
                        </div>
                    </div>
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <PlaceholderPattern />
                </div>
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <PlaceholderPattern />
                </div>
            </div>
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border md:min-h-min">
                <PlaceholderPattern />
            </div>
        </div>
    </AppLayout>
</template>
