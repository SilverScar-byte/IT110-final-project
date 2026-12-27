<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <footer class="copy flex flex-wrap justify-between gap-4 border-t py-8 text-sm">
        <span>© {{ new Date().getFullYear() }} Jericho Ariate Adalla</span>
        <Link :href="route('login')" class="hover:underline">Owner sign in</Link>
    </footer>
</template>
