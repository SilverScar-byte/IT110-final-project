<script setup lang="ts">
import PortfolioSection from './PortfolioSection.vue';
const roles = [
    ['President', '2025–2026'],
    ['Vice President', '2024–2025'],
];
</script>
<template>
    <PortfolioSection id="leadership" number="04" title="Leadership Experience">
        <ol class="ml-1 border-l">
            <li
                v-for="[role, year] in roles"
                :key="role"
                class="relative flex flex-col gap-1 pl-6 first:pb-7 sm:flex-row sm:items-baseline sm:justify-between"
            >
                <span aria-hidden="true" class="absolute -left-[5px] top-2 size-[9px] rounded-full bg-foreground ring-4 ring-background"></span>
                <h3 class="text-lg font-semibold tracking-tight">{{ role }} <span class="copy font-normal">— GaMEE</span></h3>
                <span class="copy text-sm tabular-nums">AY {{ year }}</span>
            </li>
        </ol></PortfolioSection
    >
</template>
