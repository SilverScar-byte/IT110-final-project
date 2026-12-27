<script setup lang="ts">
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { FolderOpen } from 'lucide-vue-next';

defineProps<{ title: string; description: string; total: number; shown: number }>();
</script>
<template>
    <Card class="min-w-0 rounded-xl">
        <CardHeader class="flex-row flex-wrap items-center justify-between gap-3 p-4 sm:p-6">
            <div>
                <CardTitle class="text-lg leading-6">{{ title }}</CardTitle>
                <CardDescription class="mt-1">{{ description }}</CardDescription>
            </div>
            <slot name="action" />
        </CardHeader>
        <CardContent class="px-4 pb-4 sm:px-6 sm:pb-6">
            <slot v-if="shown" />
            <div v-else class="py-6 text-center">
                <FolderOpen class="mx-auto mb-3 size-7 text-muted-foreground" aria-hidden="true" />
                <p class="font-semibold">No projects yet</p>
                <p class="mt-1 text-sm text-muted-foreground">Saved projects will appear here, newest first.</p>
            </div>
        </CardContent>
        <CardFooter class="px-4 pb-4 text-sm text-muted-foreground sm:px-6 sm:pb-6">
            <span v-if="shown < total">Showing {{ shown }} of {{ total }} projects</span>
            <span v-else>{{ total }} {{ total === 1 ? 'project' : 'projects' }}</span>
        </CardFooter>
    </Card>
</template>
