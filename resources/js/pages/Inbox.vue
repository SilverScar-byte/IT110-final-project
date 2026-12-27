<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import { Inbox } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

interface Message {
    id: number;
    name: string;
    email: string;
    message: string;
    created_at: string;
    is_read: boolean;
}
interface MessagePage {
    data: Message[];
    current_page: number;
    last_page: number;
    total: number;
}

const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Inbox', href: '/dashboard/inbox' },
];
const date = new Intl.DateTimeFormat('en', { dateStyle: 'medium', timeStyle: 'short' });
const page = ref<MessagePage>();
const selected = ref<Message>();
const loading = ref(true);
const failedPage = ref<number>();
const saving = ref(false);
const saveFailed = ref(false);

async function load(number: number) {
    loading.value = true;
    failedPage.value = undefined;
    try {
        const response = await axios.get<MessagePage>(route('inbox.index'), {
            params: { page: number },
            headers: { Accept: 'application/json' },
        });
        if (!Array.isArray(response.data?.data)) throw new Error('Invalid inbox response');
        page.value = response.data;
    } catch {
        failedPage.value = number;
    } finally {
        loading.value = false;
    }
}
onMounted(() => load(1));

async function markRead(message: Message) {
    if (saving.value || message.is_read) return;
    saving.value = true;
    saveFailed.value = false;
    try {
        const response = await axios.patch(route('inbox.read', { message: message.id }));
        if (response.status !== 204) throw new Error('Unexpected update response');
        message.is_read = true;
    } catch {
        saveFailed.value = true;
    } finally {
        saving.value = false;
    }
}
function close() {
    if (saving.value) return;
    selected.value = undefined;
    saveFailed.value = false;
}
</script>

<template>
    <Head title="Inbox" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-[1440px] space-y-6 p-4 md:p-6 lg:p-8">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Inbox</h1>
                <p class="mt-1 text-sm text-muted-foreground">Messages from your portfolio contact form.</p>
            </div>
            <Card class="min-w-0 rounded-xl">
                <CardHeader class="p-4 sm:p-6">
                    <CardTitle class="text-lg leading-6">All Messages</CardTitle>
                    <CardDescription>Newest first</CardDescription>
                </CardHeader>
                <CardContent class="px-4 pb-4 sm:px-6 sm:pb-6" :aria-busy="loading">
                    <p v-if="loading" role="status" class="py-6 text-center text-sm text-muted-foreground">Loading messages…</p>
                    <div v-else-if="failedPage" class="space-y-3 py-6 text-center">
                        <p role="alert">Could not load messages.</p>
                        <Button variant="outline" @click="load(failedPage)">Retry</Button>
                    </div>
                    <div v-else-if="!page?.data.length" class="py-6 text-center">
                        <Inbox class="mx-auto mb-3 size-7 text-muted-foreground" aria-hidden="true" />
                        <p class="font-semibold">No messages yet</p>
                        <p class="mt-1 text-sm text-muted-foreground">New contact form submissions will appear here.</p>
                    </div>
                    <table v-else class="block w-full table-fixed text-left text-sm lg:table">
                        <caption class="sr-only">
                            Contact messages, newest first
                        </caption>
                        <thead class="sr-only text-muted-foreground lg:not-sr-only lg:table-header-group">
                            <tr>
                                <th>Sender</th>
                                <th>Email</th>
                                <th class="w-44">Received</th>
                                <th class="w-28">Status</th>
                                <th class="w-24 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="block divide-y lg:table-row-group">
                            <tr v-for="item in page.data" :key="item.id" class="block py-2 lg:table-row" :class="{ 'bg-muted/50': !item.is_read }">
                                <td data-label="Sender" :class="{ 'font-semibold': !item.is_read }">{{ item.name }}</td>
                                <td data-label="Email">{{ item.email }}</td>
                                <td data-label="Received">
                                    <time :datetime="item.created_at">{{ date.format(new Date(item.created_at)) }}</time>
                                </td>
                                <td data-label="Status">
                                    <span v-if="!item.is_read" class="inline-flex w-fit items-center gap-2 font-semibold"
                                        ><span class="size-2 rounded-full bg-foreground"></span>Unread</span
                                    >
                                    <span v-else class="text-muted-foreground">Read</span>
                                </td>
                                <td data-label="Action" class="lg:text-right">
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        class="w-fit"
                                        :aria-label="'Open message from ' + item.name"
                                        @click="selected = item"
                                        >Open</Button
                                    >
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </CardContent>
                <CardFooter
                    v-if="page && !loading && !failedPage"
                    class="flex-wrap justify-between gap-3 px-4 pb-4 text-sm text-muted-foreground sm:px-6 sm:pb-6"
                >
                    <span>{{ page.total }} {{ page.total === 1 ? 'message' : 'messages' }}</span>
                    <div v-if="page.last_page > 1" class="flex items-center gap-2">
                        <Button variant="outline" size="sm" :disabled="page.current_page === 1" @click="load(page.current_page - 1)">Previous</Button>
                        <span>{{ page.current_page }} / {{ page.last_page }}</span>
                        <Button variant="outline" size="sm" :disabled="page.current_page === page.last_page" @click="load(page.current_page + 1)"
                            >Next</Button
                        >
                    </div>
                </CardFooter>
            </Card>
            <Dialog v-if="selected" :open="true" @update:open="close">
                <DialogContent class="max-h-[90dvh] w-[calc(100%-2rem)] overflow-y-auto rounded-lg [overflow-wrap:anywhere]">
                    <DialogHeader class="pr-5">
                        <DialogTitle>{{ selected.name }}</DialogTitle>
                        <DialogDescription>{{ selected.email }} · {{ date.format(new Date(selected.created_at)) }}</DialogDescription>
                    </DialogHeader>
                    <p class="whitespace-pre-wrap text-sm leading-6">{{ selected.message }}</p>
                    <p v-if="saveFailed" role="alert" class="text-sm">Could not mark this message as read. Please try again.</p>
                    <DialogFooter class="items-center gap-2">
                        <span v-if="selected.is_read" role="status" class="text-sm text-muted-foreground">Read</span>
                        <Button variant="outline" :disabled="saving" @click="close">Close</Button>
                        <Button v-if="!selected.is_read" :disabled="saving" @click="markRead(selected)">{{
                            saving ? 'Saving…' : 'Mark as Read'
                        }}</Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    </AppLayout>
</template>

<style scoped>
th,
td {
    @apply px-4 py-3 [overflow-wrap:anywhere];
}
th {
    @apply font-medium;
}
@media (max-width: 1023px) {
    td {
        display: grid;
        grid-template-columns: 5.5rem minmax(0, 1fr);
        gap: 0.5rem;
        padding: 0.5rem;
        align-items: center;
    }
    td::before {
        content: attr(data-label);
        @apply font-medium text-muted-foreground;
    }
}
</style>
