<script setup lang="ts">
import {
    Braces,
    BrainCircuit,
    ChartColumn,
    Cloud,
    CodeXml,
    Database,
    Drama,
    FileCode,
    FlaskConical,
    GitBranch,
    Github,
    HardDrive,
    Layers,
    Mountain,
    Network,
    Palette,
    ScanEye,
    ScanText,
    Search,
    Server,
    SquareTerminal,
    Triangle,
    Wind,
    Workflow,
} from 'lucide-vue-next';
import PortfolioSection from './PortfolioSection.vue';
const skills = [
    {
        label: 'Frontend',
        items: [
            ['HTML', CodeXml],
            ['CSS', Palette],
            ['JavaScript', Braces],
            ['TypeScript', FileCode],
            ['Vue.js', Layers],
            ['Nuxt', Mountain],
            ['Tailwind CSS', Wind],
        ],
    },
    {
        label: 'Backend and Database',
        items: [
            ['Node.js', Server],
            ['Laravel', Layers],
            ['Supabase', Cloud],
            ['PostgreSQL', Database],
            ['SQLite', HardDrive],
            ['Prisma', Triangle],
        ],
    },
    {
        label: 'AI and Intelligent Systems',
        items: [
            ['LLM Integration', BrainCircuit],
            ['Optical Character Recognition', ScanText],
            ['Google Cloud Vision', ScanEye],
            ['Vector Embeddings', Network],
            ['Semantic Search', Search],
        ],
    },
    {
        label: 'Development and Analytics',
        items: [
            ['Git', GitBranch],
            ['GitHub', Github],
            ['VS Code', SquareTerminal],
            ['Power BI', ChartColumn],
            ['Apache Hop', Workflow],
            ['Vitest', FlaskConical],
            ['Playwright', Drama],
        ],
    },
] as const;
</script>
<template>
    <PortfolioSection id="skills" number="02" title="Technical Skills">
        <div class="space-y-6">
            <div v-for="group in skills" :key="group.label">
                <h3 class="mb-3 font-semibold tracking-tight">{{ group.label }}</h3>
                <ul class="flex flex-wrap gap-2">
                    <li
                        v-for="[name, icon] in group.items"
                        :key="name"
                        class="inline-flex max-w-full items-center gap-2 rounded-lg border bg-muted/40 px-3 py-1.5 text-sm"
                    >
                        <component :is="icon" aria-hidden="true" class="copy size-4 shrink-0" />{{ name }}
                    </li>
                </ul>
            </div>
        </div></PortfolioSection
    >
</template>
