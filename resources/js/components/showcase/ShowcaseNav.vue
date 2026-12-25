<script setup lang="ts">
import { type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, X } from 'lucide-vue-next';
import { ref } from 'vue';

const page = usePage<SharedData>();
const menuOpen = ref(false);

const sections = [
    { label: 'Home', href: '#home' },
    { label: 'About', href: '#about-me' },
    { label: 'Skills', href: '#skills' },
    { label: 'Projects', href: '#projects' },
    { label: 'Experience', href: '#experience' },
    { label: 'Contact', href: '#contact' },
];
</script>

<template>
    <header class="sticky top-0 z-50 bg-[#420b2b] text-white shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="#home" class="text-lg font-bold tracking-tight hover:text-pink-200">
                Trixi P. Ilola
            </a>

            <nav class="hidden items-center gap-5 md:flex">
                <a
                    v-for="item in sections"
                    :key="item.href"
                    :href="item.href"
                    class="text-sm font-semibold text-white transition hover:text-pink-200"
                >
                    {{ item.label }}
                </a>
                <Link
                    v-if="page.props.auth.user"
                    href="/dashboard"
                    class="rounded-md bg-pink-200 px-3.5 py-1.5 text-sm font-semibold text-[#420b2b] transition hover:bg-white"
                >
                    Dashboard
                </Link>
                <Link
                    v-else
                    href="/login"
                    class="rounded-md border border-pink-200/70 px-3.5 py-1.5 text-sm font-semibold text-pink-100 transition hover:bg-pink-200 hover:text-[#420b2b]"
                >
                    Owner Sign In
                </Link>
            </nav>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-md p-2 text-white hover:bg-white/10 md:hidden"
                :aria-expanded="menuOpen"
                aria-label="Toggle menu"
                @click="menuOpen = !menuOpen"
            >
                <X v-if="menuOpen" class="size-5" />
                <Menu v-else class="size-5" />
            </button>
        </div>

        <div v-if="menuOpen" class="border-t border-white/15 bg-[#420b2b] px-4 py-3 md:hidden">
            <div class="flex flex-col gap-2">
                <a
                    v-for="item in sections"
                    :key="item.href"
                    :href="item.href"
                    class="rounded-md px-3 py-2 text-sm font-semibold text-white hover:bg-white/10"
                    @click="menuOpen = false"
                >
                    {{ item.label }}
                </a>
                <Link
                    v-if="page.props.auth.user"
                    href="/dashboard"
                    class="mt-1 rounded-md bg-pink-200 px-3 py-2 text-center text-sm font-semibold text-[#420b2b]"
                    @click="menuOpen = false"
                >
                    Dashboard
                </Link>
                <Link
                    v-else
                    href="/login"
                    class="mt-1 rounded-md border border-pink-200/70 px-3 py-2 text-center text-sm font-semibold text-pink-100"
                    @click="menuOpen = false"
                >
                    Owner Sign In
                </Link>
            </div>
        </div>
    </header>
</template>
