<script setup lang="ts">
import { type Project, webLink } from '@/lib/projects';
import { ArrowUpRight, FolderOpen } from 'lucide-vue-next';
import PortfolioSection from './PortfolioSection.vue';
defineProps<{ projects: Project[] }>();
</script>
<template>
    <PortfolioSection id="projects" number="03" title="Selected Projects">
        <div v-if="projects.length" class="grid gap-4 [overflow-wrap:anywhere] lg:grid-cols-2">
            <article
                v-for="project in projects"
                :key="project.id"
                class="flex min-w-0 flex-col rounded-xl border bg-card p-5 transition-colors focus-within:border-foreground/60 hover:border-foreground/40 xl:p-6"
            >
                <p class="label copy">{{ project.category }}</p>
                <h3 class="mb-2 mt-3 text-xl font-semibold tracking-tight">{{ project.title }}</h3>
                <p class="copy flex-1 whitespace-pre-line leading-7">{{ project.description }}</p>
                <a
                    v-if="webLink(project.project_url)"
                    :href="project.project_url"
                    :aria-label="'View project: ' + project.title"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-5 inline-flex items-center gap-2 self-start text-sm font-semibold underline underline-offset-4"
                    >View project <ArrowUpRight class="size-4"
                /></a>
            </article>
        </div>
        <div v-else class="copy flex items-center gap-4 rounded-xl border border-dashed p-7">
            <FolderOpen aria-hidden="true" class="size-6 shrink-0" />No projects published yet.
        </div>
    </PortfolioSection>
</template>
