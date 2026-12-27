<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import type { Project } from '@/lib/projects';
import { FormKit } from '@formkit/vue';
import { router } from '@inertiajs/vue3';
import { onUnmounted, ref } from 'vue';

const props = defineProps<{ project: Project | null; action: 'create' | 'edit' | 'delete' }>();
const emit = defineEmits<{ close: []; success: [message: string] }>();
const creating = props.action === 'create';
const editing = props.action === 'edit';
const showForm = creating || editing;
const busy = ref(false);
const errors = ref<Record<string, string>>({});
const fields = [
    { name: 'title', label: 'Title', type: 'text' },
    { name: 'category', label: 'Category', type: 'text' },
    { name: 'description', label: 'Description', type: 'textarea' },
    { name: 'project_url', label: 'Project URL (optional)', type: 'text' },
] as const;
function close() {
    if (!busy.value) emit('close');
}
function failed() {
    if (busy.value) errors.value = { project: 'Request failed. Refresh the page and try again.' };
}
const stopException = router.on('exception', failed);
const stopInvalid = router.on('invalid', failed);
onUnmounted(() => {
    stopException();
    stopInvalid();
});
function submit(values?: Record<string, string>) {
    if (busy.value) return;
    busy.value = true;
    errors.value = {};
    const options = {
        preserveScroll: true,
        onError: (messages: Record<string, string>) => {
            errors.value = messages;
        },
        onSuccess: () => {
            emit(
                'success',
                creating
                    ? 'Project created successfully.'
                    : editing
                    ? 'Project updated.'
                    : 'Project deleted.',
            );
            emit('close');
        },
        onFinish: () => {
            busy.value = false;
        },
    };
    const data = {
        ...values,
        project_url: values?.project_url || null,
    };

    if (creating) {
        router.post(route('projects.store'), data, options);
    } else if (props.project) {
        const params = { project: props.project.id };

        if (editing) {
            router.patch(route('projects.update', params), data, options);
        } else {
            router.delete(route('projects.destroy', params), options);
        }
    }
}
</script>
<template>
    <Dialog :open="true" @update:open="close">
        <DialogContent class="max-h-[90dvh] w-[calc(100%-2rem)] overflow-y-auto rounded-lg [overflow-wrap:anywhere]">
            <DialogHeader>
                <DialogTitle>
                    {{
                        creating
                            ? 'Add Project'
                            : editing
                            ? 'Edit Project'
                            : 'Delete Project?'
                    }}
                </DialogTitle>

                <DialogDescription>
                    {{
                        creating
                            ? 'Add a new project to your public portfolio.'
                            : editing
                            ? 'Save your changes to the public portfolio.'
                            : `Permanently delete “${project?.title}”? This cannot be undone.`
                    }}
                </DialogDescription>
            </DialogHeader>
            <p v-if="errors.project" role="alert" class="text-sm text-red-600 dark:text-red-400">{{ errors.project }}</p>
            <FormKit v-if="showForm" type="form" :actions="false" :disabled="busy" form-class="grid min-w-0 gap-4" @submit="submit">
                <FormKit
                    v-for="field in fields"
                    :key="field.name"
                    v-bind="field"
                    :value="project?.[field.name] ?? ''"
                    :errors="errors[field.name] ? [errors[field.name]] : []"
                    outer-class="min-w-0"
                    label-class="mb-1.5 block text-sm font-medium"
                    input-class="w-full rounded-md border bg-background px-3 py-2 text-sm shadow-sm focus:ring-1 focus:ring-ring"
                    message-class="mt-1 text-sm text-red-600 dark:text-red-400"
                    :rows="field.type === 'textarea' ? 4 : undefined"
                />
                <DialogFooter class="gap-2">
                    <Button type="button" variant="outline" :disabled="busy" @click="close">Cancel</Button>
                    <Button type="submit" :disabled="busy">
                        {{
                            busy
                                ? 'Saving…'
                                : creating
                                ? 'Add Project'
                                : 'Save changes'
                        }}
                    </Button>
                </DialogFooter>
            </FormKit>
            <DialogFooter v-else class="gap-2">
                <Button variant="outline" :disabled="busy" @click="close">Cancel</Button>
                <Button variant="destructive" :disabled="busy" @click="submit()">{{ busy ? 'Deleting…' : 'Delete Project' }}</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
