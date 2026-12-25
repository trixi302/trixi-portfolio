<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type InboxMessage, type SharedData } from '@/types';
import { Head, router, usePage } from '@inertiajs/vue3';
import { CheckCheck, CheckCircle2, Mail, MailOpen, Trash2 } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    messages: InboxMessage[];
}>();

const page = usePage<SharedData>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Messages Inbox', href: '/admin/messages' },
];

const unreadTotal = computed(() => props.messages.filter((item) => !item.is_read).length);
const notice = computed(() => page.props.notice ?? null);

function formatTimestamp(iso: string): string {
    return new Date(iso).toLocaleString();
}

function toggleMessageRead(item: InboxMessage): void {
    router.patch(route('inbox.toggle', { visitorMessage: item.id }), {}, { preserveScroll: true });
}

function deleteMessage(item: InboxMessage): void {
    if (!window.confirm(`Delete message "${item.subject}"?`)) {
        return;
    }

    router.delete(route('inbox.delete', { visitorMessage: item.id }), { preserveScroll: true });
}
</script>

<template>
    <Head title="Messages Inbox" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Messages Inbox</h1>
                <p class="text-sm text-muted-foreground">
                    {{ unreadTotal }} unread of {{ messages.length }} total visitor messages.
                </p>
            </div>

            <div
                v-if="notice"
                role="status"
                class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300"
            >
                <CheckCircle2 class="size-4 shrink-0" />
                <span>{{ notice }}</span>
            </div>

            <div v-if="messages.length > 0" class="space-y-4">
                <article
                    v-for="item in messages"
                    :key="item.id"
                    class="rounded-xl border bg-card p-5 shadow-sm"
                    :class="!item.is_read ? 'border-l-4 border-l-[#420b2b]' : 'opacity-90'"
                >
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <Mail v-if="!item.is_read" class="size-4 text-[#420b2b] dark:text-pink-300" />
                                <MailOpen v-else class="size-4 text-muted-foreground" />
                                <h2 class="text-base font-semibold">{{ item.subject }}</h2>
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="!item.is_read ? 'bg-[#fdeef4] text-[#420b2b]' : 'bg-muted text-muted-foreground'"
                                >
                                    {{ item.is_read ? 'Read' : 'Unread' }}
                                </span>
                            </div>
                            <p class="text-xs text-muted-foreground">
                                From <strong>{{ item.sender_name }}</strong> ({{ item.sender_email }}) &middot; {{ formatTimestamp(item.created_at) }}
                            </p>
                            <p class="pt-2 text-sm leading-relaxed">{{ item.body }}</p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-accent"
                                @click="toggleMessageRead(item)"
                            >
                                <CheckCheck class="size-3.5" />
                                {{ item.is_read ? 'Mark Unread' : 'Mark as Read' }}
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/50"
                                @click="deleteMessage(item)"
                            >
                                <Trash2 class="size-3.5" />
                                Delete
                            </button>
                        </div>
                    </div>
                </article>
            </div>

            <div v-else class="rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground">
                No messages yet.
            </div>
        </div>
    </AppLayout>
</template>
