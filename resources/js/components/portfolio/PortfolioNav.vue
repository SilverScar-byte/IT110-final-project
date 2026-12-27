<script setup lang="ts">
import { useAppearance } from '@/composables/useAppearance';
import { Menu, Monitor, Moon, Sun, X } from 'lucide-vue-next';
import { ref } from 'vue';
const { appearance, updateAppearance } = useAppearance();
const modes = [
    ['light', Sun],
    ['dark', Moon],
    ['system', Monitor],
] as const;
const links = ['About', 'Skills', 'Projects', 'Leadership', 'Contact'];
const open = ref(false);
</script>
<template>
    <header class="relative flex h-20 items-center justify-between border-b" @keydown.esc="open = false">
        <a href="#top" aria-label="Jericho Ariate Adalla home" class="text-2xl font-bold tracking-[-.08em]" @click="open = false"
            >JAA<span class="text-neutral-500">.</span></a
        >
        <nav
            id="sections"
            aria-label="Portfolio"
            :class="open ? 'flex' : 'hidden'"
            class="absolute inset-x-0 top-full z-10 flex-col gap-5 border-b bg-background py-6 text-sm font-medium md:static md:flex md:flex-row md:gap-5 md:border-0 lg:gap-8"
        >
            <a v-for="link in links" :key="link" :href="'#' + link.toLowerCase()" @click="open = false">{{ link }}</a>
        </nav>
        <div class="flex items-center gap-3">
            <div role="group" aria-label="Theme" class="flex rounded-full border bg-muted/60 p-1">
                <button
                    v-for="[mode, Icon] in modes"
                    :key="mode"
                    :title="mode + ' theme'"
                    :aria-label="mode + ' theme'"
                    :aria-pressed="appearance === mode"
                    class="grid size-8 place-items-center rounded-full transition-colors"
                    :class="appearance === mode ? 'bg-background shadow-sm ring-1 ring-border' : 'copy hover:bg-secondary'"
                    @click="updateAppearance(mode)"
                >
                    <component :is="Icon" class="size-4" />
                </button>
            </div>
            <button class="p-2 md:hidden" aria-controls="sections" :aria-expanded="open" aria-label="Toggle navigation" @click="open = !open">
                <component :is="open ? X : Menu" class="size-5" />
            </button>
        </div>
    </header>
</template>
