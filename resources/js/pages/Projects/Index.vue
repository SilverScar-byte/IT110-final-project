<script setup lang="ts">
import ProjectDialog from '@/components/ProjectDialog.vue';
import ProjectTableCard from '@/components/ProjectTableCard.vue';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type Project, webLink } from '@/lib/projects';
import { Head } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{ projects: (Project & { created_at: string | null })[] }>();
const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Manage Projects', href: '/dashboard/projects' },
];
const date = new Intl.DateTimeFormat('en', { dateStyle: 'medium' });
const selection = ref<{ project: Project | null; action: 'create' | 'edit' | 'delete' }>();
const message = ref('');
function select(project: Project, action: 'edit' | 'delete') {
    message.value = '';
    selection.value = { project, action };
}
function addProject() {
    message.value = '';
    selection.value = {
        project: null,
        action: 'create',
    };
}
</script>
<template>
    <Head title="Manage Projects" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 md:p-6 lg:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight">Manage Projects</h1>
                    <p class="mt-1 text-sm text-muted-foreground">Changes appear on your public portfolio.</p>
                </div>
                <Button @click="addProject">
                    <Plus />
                    Add Project
                </Button>
            </div>
            <p role="status" v-if="message" class="rounded-lg border bg-muted p-4 text-sm">{{ message }}</p>
            <ProjectTableCard
                title="All Projects"
                description="Review, edit, or delete saved projects."
                :total="projects.length"
                :shown="projects.length"
            >
                <table class="block w-full table-fixed text-left text-sm lg:table">
                    <caption class="sr-only">
                        Portfolio projects, newest first
                    </caption>
                    <thead class="sr-only bg-muted text-muted-foreground lg:not-sr-only lg:table-header-group">
                        <tr>
                            <th>Title</th>
                            <th class="w-[17%]">Category</th>
                            <th>Project URL</th>
                            <th class="w-36">Date created</th>
                            <th class="w-32 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="block divide-y lg:table-row-group">
                        <tr v-for="project in projects" :key="project.id" class="block py-2 lg:table-row">
                            <td data-label="Title" class="font-semibold">{{ project.title }}</td>
                            <td data-label="Category">{{ project.category }}</td>
                            <td data-label="Project URL">
                                <a
                                    v-if="webLink(project.project_url)"
                                    class="underline underline-offset-4 hover:text-muted-foreground"
                                    :href="project.project_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    >{{ project.project_url }}</a
                                ><span v-else>{{ project.project_url || '—' }}</span>
                            </td>
                            <td data-label="Date created">{{ project.created_at ? date.format(new Date(project.created_at)) : '—' }}</td>
                            <td data-label="Actions">
                                <div class="flex gap-2 lg:justify-end">
                                    <Button
                                        variant="outline"
                                        size="icon"
                                        :aria-label="'Edit ' + project.title"
                                        title="Edit project"
                                        @click="select(project, 'edit')"
                                        ><Pencil
                                    /></Button>
                                    <Button
                                        variant="outline"
                                        size="icon"
                                        class="text-red-600 dark:text-red-400"
                                        :aria-label="'Delete ' + project.title"
                                        title="Delete project"
                                        @click="select(project, 'delete')"
                                        ><Trash2
                                    /></Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </ProjectTableCard>
            <ProjectDialog v-if="selection" v-bind="selection" @close="selection = undefined" @success="message = $event" />
        </div>
    </AppLayout>
</template>
<style scoped>
th,
td {
    @apply px-4 py-3 [overflow-wrap:anywhere];
}
th {
    @apply font-medium;
}
@media (max-width: 1023px) {
    td {
        display: grid;
        padding: 0.5rem 0;
        grid-template-columns: 5.5rem minmax(0, 1fr);
        gap: 0.5rem;
        align-items: center;
    }
    td::before {
        content: attr(data-label);
        @apply text-xs font-medium text-muted-foreground;
    }
}
</style>
