<script setup lang="ts">
import { type PortfolioProject } from '@/types';
import { ExternalLink, FolderHeart } from 'lucide-vue-next';

defineProps<{
    projects: PortfolioProject[];
}>();
</script>

<template>
    <section id="projects" class="bg-white px-4 py-14 text-center sm:px-6">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-2xl font-bold text-[#420b2b] sm:text-3xl">My Projects</h2>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Projects stored in SQLite and managed from Trixi's private admin dashboard.
            </p>

            <div
                v-if="projects.length > 0"
                class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
            >
                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="flex flex-col rounded-xl border border-[#420b2b] bg-white p-5 text-left shadow-sm transition hover:-translate-y-1 hover:shadow-md"
                >
                    <img
                        v-if="project.thumbnail_path"
                        :src="project.thumbnail_path"
                        :alt="project.title"
                        class="mb-4 h-36 w-full rounded-md object-cover"
                    />
                    <div
                        v-else
                        class="mb-4 flex h-36 w-full items-center justify-center rounded-md bg-gradient-to-br from-[#420b2b] to-[#831843] text-pink-100"
                    >
                        <FolderHeart class="size-10 opacity-85" />
                    </div>

                    <span class="mb-2 self-start rounded-full bg-[#fdeef4] px-2.5 py-0.5 text-xs font-semibold text-[#420b2b]">
                        {{ project.category }}
                    </span>

                    <h3 class="text-lg font-bold text-slate-900">{{ project.title }}</h3>

                    <p v-if="project.tech_stack" class="mt-1 text-xs italic text-slate-600">
                        Made with: {{ project.tech_stack }}
                    </p>

                    <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-700">
                        {{ project.description }}
                    </p>

                    <div class="mt-4">
                        <a
                            v-if="project.project_url"
                            :href="project.project_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-[#420b2b] px-4 py-2 text-xs font-semibold text-white transition hover:bg-pink-200 hover:text-[#420b2b]"
                        >
                            View Project
                            <ExternalLink class="size-3.5" />
                        </a>
                    </div>
                </article>
            </div>

            <div
                v-else
                class="mt-8 rounded-xl border border-dashed border-[#420b2b]/40 bg-[#fdf6f9] p-8 text-sm text-slate-600"
            >
                No projects added yet. Sign in as owner to create your first project.
            </div>
        </div>
    </section>
</template>
