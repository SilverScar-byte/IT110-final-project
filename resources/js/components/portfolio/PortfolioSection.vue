<script setup lang="ts">
defineProps<{ id: string; title: string; number: string }>();
</script>
<template>
    <section :id="id" class="grid gap-6 border-t py-10 md:grid-cols-[1fr_2fr] md:gap-8 md:py-14">
        <h2 class="flex items-baseline gap-3 text-2xl font-semibold tracking-tight lg:text-[1.7rem]">
            <span class="label copy">{{ number }}</span
            >{{ title }}
        </h2>
        <div class="min-w-0"><slot /></div>
    </section>
</template>
