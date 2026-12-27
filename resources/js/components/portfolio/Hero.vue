<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { ArrowDown, ArrowUpRight } from 'lucide-vue-next';
</script>
<template>
    <section class="grid items-center gap-7 py-10 md:grid-cols-[1.3fr_1fr] md:py-16 lg:py-20">
        <div>
            <p class="label copy flex items-center gap-3"><span class="h-px w-8 bg-current" />Developer portfolio</p>
            <h1 class="mb-5 mt-6 text-[clamp(2.6rem,7vw,5.6rem)] font-semibold leading-[.99] tracking-[-.065em]">Jericho Ariate<br />Adalla</h1>
            <p class="text-lg font-semibold tracking-tight sm:text-xl">Full-Stack Developer | AI Integration</p>
            <p class="copy mt-3 max-w-[34rem] leading-7">
                I build practical software solutions that combine modern web technologies, intelligent systems, and user-centered design. My interests
                include full-stack development, artificial intelligence integration, and digital process automation.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <Button as="a" href="#projects" class="h-11 gap-3 rounded-full px-5">View Projects <ArrowDown /></Button>
                <Button as="a" href="#contact" variant="outline" class="h-11 gap-3 rounded-full px-5">Get in Touch <ArrowUpRight /></Button>
            </div>
        </div>
        <svg viewBox="-245 -220 490 440" class="mx-auto w-full max-w-[245px] md:max-w-none" aria-hidden="true" fill="none" stroke="currentColor">
            <path d="M-228 -202h12m-6 -6v12M216 -202h12m-6 -6v12M-228 202h12m-6 -6v12M216 202h12m-6 -6v12" opacity=".45" />
            <g transform="rotate(-32) scale(.93)" stroke-width="1.2">
                <ellipse
                    v-for="i in 88"
                    :key="i"
                    :cx="(i - 44.5) * 2.55"
                    cy="0"
                    rx="90"
                    ry="151"
                    :transform="'rotate(' + (i - 44.5) * 1.75 + ' ' + (i - 44.5) * 2.55 + ' 0)'"
                />
            </g>
        </svg>
    </section>
</template>
