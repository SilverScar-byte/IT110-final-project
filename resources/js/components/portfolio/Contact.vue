<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { FormKit } from '@formkit/vue';
import { router } from '@inertiajs/vue3';
import { ArrowUpRight, Github, Linkedin, Mail } from 'lucide-vue-next';
import { onUnmounted, ref } from 'vue';
import PortfolioSection from './PortfolioSection.vue';
const email = 'jerichoa.adalla@gmail.com';
const contacts = [
    { label: 'Email', icon: Mail, text: email, href: 'mailto:' + email },
    { label: 'GitHub', icon: Github, text: 'SilverScar-byte', href: 'https://github.com/SilverScar-byte' },
    { label: 'LinkedIn', icon: Linkedin, text: 'Jericho Adalla', href: 'https://www.linkedin.com/in/jericho-adalla-317898327' },
];

const fields = [
    { name: 'name', label: 'Name', type: 'text' },
    { name: 'email', label: 'Email', type: 'email' },
    { name: 'message', label: 'Message', type: 'textarea' },
] as const;
const processing = ref(false);
const errors = ref<Record<string, string>>({});
const sent = ref(false);
const formKey = ref(0);

const stopInvalid = router.on('invalid', (event) => {
    if (!processing.value || event.detail.response.status !== 429) return;
    event.preventDefault();
    errors.value = { contact: 'Too many attempts. Please wait a minute before trying again.' };
});
onUnmounted(stopInvalid);

function submit(values: Record<string, string>) {
    if (processing.value) return;
    processing.value = true;
    sent.value = false;
    errors.value = {};
    router.post(route('contact.store'), values, {
        preserveScroll: true,
        onError: (messages) => {
            errors.value = messages;
        },
        onSuccess: () => {
            formKey.value++;
            sent.value = true;
        },
        onFinish: () => {
            processing.value = false;
        },
    });
}
</script>
<template>
    <PortfolioSection id="contact" number="05" title="Contact">
        <ul class="divide-y">
            <li v-for="item in contacts" :key="item.label">
                <a :href="item.href" class="group flex items-center gap-4 rounded-sm py-4">
                    <component :is="item.icon" class="size-5 shrink-0" aria-hidden="true" />
                    <span class="grid min-w-0 flex-1 gap-1 sm:grid-cols-[7rem_1fr]"
                        ><span class="font-semibold">{{ item.label }}</span
                        ><span class="copy underline-offset-4 [overflow-wrap:anywhere] group-hover:underline">{{ item.text }}</span></span
                    >
                    <ArrowUpRight class="size-4 shrink-0" aria-hidden="true" />
                </a>
            </li>
        </ul>
        <div @input="sent = false">
            <FormKit
                :key="formKey"
                type="form"
                :actions="false"
                :disabled="processing"
                form-class="mt-6 grid gap-5 sm:grid-cols-2"
                novalidate
                @submit="submit"
            >
                <FormKit
                    v-for="field in fields"
                    :key="field.name"
                    v-bind="field"
                    :autocomplete="field.name === 'message' ? undefined : field.name"
                    :rows="field.name === 'message' ? 5 : undefined"
                    :errors="errors[field.name] ? [errors[field.name]] : []"
                    :outer-class="field.name === 'message' ? 'min-w-0 sm:col-span-2' : 'min-w-0'"
                    label-class="mb-1.5 block text-sm font-medium"
                    input-class="w-full rounded-md border bg-background px-3 py-2 text-base text-foreground focus:ring-1 focus:ring-ring sm:text-sm"
                    message-class="mt-1 text-sm font-medium"
                />
                <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row sm:items-center">
                    <Button type="submit" :disabled="processing">{{ processing ? 'Sending…' : 'Send message' }}</Button>
                    <p v-if="errors.contact" role="alert" class="text-sm">{{ errors.contact }}</p>
                    <p v-if="sent" role="status" class="copy text-sm">Thanks! Your message has been sent.</p>
                </div>
            </FormKit>
        </div>
    </PortfolioSection>
</template>
