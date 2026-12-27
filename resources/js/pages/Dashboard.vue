<script setup lang="ts">
import ProjectTableCard from '@/components/ProjectTableCard.vue';
import { Button } from '@/components/ui/button';
import { Card, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import type { Project } from '@/lib/projects';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, FolderKanban, Link2, Tags } from 'lucide-vue-next';

defineProps<{
    stats: { total: number; categories: number; linked: number };
    recentProjects: (Pick<Project, 'id' | 'title' | 'category'> & { created_at: string | null })[];
}>();
const date = new Intl.DateTimeFormat('en', { dateStyle: 'medium' });
const metrics = [
    { key: 'total', label: 'Total Projects', icon: FolderKanban, description: 'All saved portfolio projects.' },
    { key: 'categories', label: 'Categories', icon: Tags, description: 'Distinct categories in use.' },
    { key: 'linked', label: 'Projects with Links', icon: Link2, description: 'Projects with a saved URL.' },
] as const;
</script>
<template>
    <Head title="Dashboard" />
    <AppLayout :breadcrumbs="[{ title: 'Dashboard', href: '/dashboard' }]">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 md:p-6 lg:p-8">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
                <p class="mt-1 text-sm text-muted-foreground">Manage and monitor your personal portfolio.</p>
            </div>
            <section aria-label="Project summary" class="grid gap-4 lg:grid-cols-3 xl:gap-6">
                <Card v-for="metric in metrics" :key="metric.key" class="rounded-xl">
                    <CardHeader class="gap-0 p-5 xl:p-6">
                        <CardTitle class="flex items-center justify-between gap-2 text-sm font-medium leading-5 tracking-normal"
                            >{{ metric.label }}<component :is="metric.icon" class="size-4 shrink-0 text-muted-foreground" aria-hidden="true"
                        /></CardTitle>
                        <p class="mb-1 mt-3 text-3xl font-semibold tabular-nums tracking-tight">{{ stats[metric.key] }}</p>
                        <CardDescription>{{ metric.description }}</CardDescription>
                    </CardHeader>
                </Card>
            </section>
            <ProjectTableCard
                title="Recent Projects"
                description="Your five most recently created projects."
                :shown="recentProjects.length"
                :total="stats.total"
            >
                <template #action>
                    <Button as-child variant="outline" size="sm"
                        ><Link :href="route('projects.index')">View All <ArrowRight /></Link
                    ></Button>
                </template>
                <table class="w-full table-fixed text-left text-sm">
                    <caption class="sr-only">
                        Recently created portfolio projects
                    </caption>
                    <thead class="bg-muted text-muted-foreground">
                        <tr>
                            <th class="w-1/2">Title</th>
                            <th class="hidden sm:table-cell">Category</th>
                            <th class="w-28 text-right sm:w-36">Date created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="project in recentProjects" :key="project.id">
                            <td class="font-medium">
                                {{ project.title
                                }}<span class="mt-1 block text-xs font-normal text-muted-foreground sm:hidden">{{ project.category }}</span>
                            </td>
                            <td class="hidden sm:table-cell">{{ project.category }}</td>
                            <td class="text-right text-muted-foreground">
                                {{ project.created_at ? date.format(new Date(project.created_at)) : '—' }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </ProjectTableCard>
        </div>
    </AppLayout>
</template>
<style scoped>
th,
td {
    @apply px-2 py-3 [overflow-wrap:anywhere] sm:px-4;
}
th {
    @apply font-medium;
}
</style>
