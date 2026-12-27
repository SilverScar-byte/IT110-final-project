<script setup lang="ts">
import About from '@/components/portfolio/About.vue';
import Contact from '@/components/portfolio/Contact.vue';
import Experience from '@/components/portfolio/Experience.vue';
import Hero from '@/components/portfolio/Hero.vue';
import PortfolioFooter from '@/components/portfolio/PortfolioFooter.vue';
import PortfolioNav from '@/components/portfolio/PortfolioNav.vue';
import Projects from '@/components/portfolio/Projects.vue';
import Skills from '@/components/portfolio/Skills.vue';
import type { Project } from '@/lib/projects';
import { Head } from '@inertiajs/vue3';

defineProps<{ projects: Project[] }>();
</script>
<template>
    <Head title="Jericho Ariate Adalla | Developer Portfolio" />
    <div id="top" class="portfolio mx-auto max-w-[1200px] px-6 sm:px-10">
        <PortfolioNav />
        <main>
            <Hero />
            <About />
            <Skills />
            <Projects :projects="projects" />
            <Experience />
            <Contact />
        </main>
        <PortfolioFooter />
    </div>
</template>
<style>
.portfolio {
    --copy: #525252;
}
.dark .portfolio {
    --copy: #b5b5b5;
}
.portfolio .copy {
    color: var(--copy);
}
.portfolio .label {
    @apply font-mono text-xs uppercase tracking-[.14em];
}
.portfolio a:hover {
    @apply opacity-75;
}
.portfolio a {
    @apply transition-opacity;
}
.portfolio :focus-visible {
    @apply outline outline-2 outline-offset-4;
}
</style>
