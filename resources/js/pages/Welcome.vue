<script setup lang="ts">
import ShowcaseAbout from '@/components/showcase/ShowcaseAbout.vue';
import ShowcaseContact from '@/components/showcase/ShowcaseContact.vue';
import ShowcaseEducation from '@/components/showcase/ShowcaseEducation.vue';
import ShowcaseFooter from '@/components/showcase/ShowcaseFooter.vue';
import ShowcaseHero from '@/components/showcase/ShowcaseHero.vue';
import ShowcaseNav from '@/components/showcase/ShowcaseNav.vue';
import ShowcaseProjects from '@/components/showcase/ShowcaseProjects.vue';
import ShowcaseSkills from '@/components/showcase/ShowcaseSkills.vue';
import { type PortfolioProject } from '@/types';
import { Head } from '@inertiajs/vue3';

defineProps<{
    projects: PortfolioProject[];
}>();
</script>

<template>
    <Head title="Trixi P. Ilola | Portfolio" />

    <div class="portfolio-public min-h-screen scroll-smooth bg-[#fdf6f9] text-slate-800">
        <ShowcaseNav />
        <main>
            <ShowcaseHero />
            <ShowcaseAbout />
            <ShowcaseSkills />
            <ShowcaseProjects :projects="projects" />
            <ShowcaseEducation />
            <ShowcaseContact />
        </main>
        <ShowcaseFooter />
    </div>
</template>
