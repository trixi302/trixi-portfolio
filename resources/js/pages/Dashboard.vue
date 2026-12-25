<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { FolderKanban, Globe, Lock, Mail, ShieldCheck } from 'lucide-vue-next';

defineProps<{
    summary: {
        projectCount: number;
        unreadMessages: number;
        totalMessages: number;
    };
}>();

const page = usePage<SharedData>();
const isOwner = Boolean(page.props.auth.user?.is_owner);

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col justify-between gap-4 rounded-xl border bg-card p-6 shadow-sm sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight">Trixi's Portfolio Admin</h1>
                        <span
                            v-if="isOwner"
                            class="inline-flex items-center gap-1 rounded-full bg-[#420b2b]/10 px-2.5 py-0.5 text-xs font-semibold text-[#420b2b] dark:bg-pink-500/20 dark:text-pink-200"
                        >
                            <ShieldCheck class="size-3.5" />
                            Owner
                        </span>
                        <span
                            v-else
                            class="inline-flex items-center gap-1 rounded-full bg-amber-500/15 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-300"
                        >
                            <Lock class="size-3.5" />
                            Guest Account
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Signed in as {{ page.props.auth.user?.name }} ({{ page.props.auth.user?.email }}).
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <Link
                        href="/"
                        class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition hover:bg-accent"
                    >
                        <Globe class="size-4" />
                        View Public Portfolio
                    </Link>
                    <Link
                        v-if="isOwner"
                        href="/admin/projects"
                        class="inline-flex items-center gap-2 rounded-lg bg-[#420b2b] px-4 py-2 text-sm font-medium text-white transition hover:bg-[#5f123f]"
                    >
                        <FolderKanban class="size-4" />
                        Manage Projects
                    </Link>
                </div>
            </div>

            <div
                v-if="!isOwner"
                class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200"
            >
                Only the portfolio owner (`trixi.ilola@carsu.edu.ph`) can add, edit, or delete portfolio projects or view private messages.
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div class="flex items-center justify-between text-sm font-medium text-muted-foreground">
                        <span>Published Projects</span>
                        <FolderKanban class="size-4 text-[#420b2b] dark:text-pink-300" />
                    </div>
                    <p class="mt-3 text-3xl font-bold">{{ summary.projectCount }}</p>
                    <Link
                        v-if="isOwner"
                        href="/admin/projects"
                        class="mt-3 inline-block text-xs font-semibold text-[#420b2b] hover:underline dark:text-pink-300"
                    >
                        Open Manage Projects &rarr;
                    </Link>
                </div>

                <div class="rounded-xl border bg-card p-5 shadow-sm">
                    <div class="flex items-center justify-between text-sm font-medium text-muted-foreground">
                        <span>Unread Visitor Messages</span>
                        <Mail class="size-4 text-[#420b2b] dark:text-pink-300" />
                    </div>
                    <p class="mt-3 text-3xl font-bold">{{ isOwner ? summary.unreadMessages : '—' }}</p>
                    <Link
                        v-if="isOwner"
                        href="/admin/messages"
                        class="mt-3 inline-block text-xs font-semibold text-[#420b2b] hover:underline dark:text-pink-300"
                    >
                        Open Messages Inbox ({{ summary.totalMessages }} total) &rarr;
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
