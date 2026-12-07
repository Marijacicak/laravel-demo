<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Stopwatch',
        href: '/stopwatch',
    },
];
</script>

<template>
    <Head title="Stopwatch" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="flex flex-col h-full p-4">
                    <h1 class="text-2xl font-bold mb-4">Stopwatch</h1>
                    <PlaceholderPattern />
                </div>
            </div>
        </div>
    </AppLayout>
</template>
