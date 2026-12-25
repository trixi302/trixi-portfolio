<script setup lang="ts">
const skillList = [
    {
        name: 'Basic Graphic Design',
        detail: 'Using Canva and layout principles for creating clean posters and presentations.',
    },
    {
        name: 'Teamwork / Collaboration',
        detail: 'Working cooperatively with groupmates to deliver school projects on time.',
    },
    {
        name: 'Adaptability',
        detail: 'Adjusting smoothly to new development tools, workflows, and frameworks.',
    },
    {
        name: 'Algorithmic Thinking',
        detail: 'Breaking down problems into clear step-by-step program logic.',
    },
    {
        name: 'Active Listening',
        detail: 'Listening carefully to feedback and suggestions before deciding.',
    },
    {
        name: 'Problem Solving',
        detail: 'Debugging code issues and improving through hands-on troubleshooting.',
    },
];
</script>

<template>
    <section id="skills" class="bg-[#fdf6f9] px-4 py-14 text-center sm:px-6">
        <div class="mx-auto max-w-6xl">
            <h2 class="text-2xl font-bold text-[#420b2b] sm:text-3xl">Skills</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="skill in skillList"
                    :key="skill.name"
                    class="rounded-xl border border-[#420b2b] bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                >
                    <h3 class="text-base font-bold text-[#420b2b]">{{ skill.name }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ skill.detail }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
