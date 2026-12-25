<script setup lang="ts">
const milestones = [
    {
        year: '2024 - Present',
        title: 'Bachelor of Science in Information Systems',
        place: 'Caraga State University',
    },
    {
        year: '2021 - 2023',
        title: 'Senior High School',
        place: 'Don Jose Memorial College',
    },
    {
        year: '2025',
        title: 'Group Project Member',
        place: 'School Projects',
    },
    {
        year: '2024 - 2025',
        title: 'Poster and Presentation Designer',
        place: 'School Activities',
    },
];
</script>

<template>
    <section id="experience" class="bg-[#fdf6f9] px-4 py-14 text-center sm:px-6">
        <div class="mx-auto max-w-4xl">
            <h2 class="text-2xl font-bold text-[#420b2b] sm:text-3xl">Education and Experience</h2>

            <div class="mt-8 overflow-x-auto rounded-xl border border-[#420b2b] bg-white shadow-sm">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="bg-[#420b2b] text-white">
                        <tr>
                            <th class="border-b border-[#420b2b] px-4 py-3 font-semibold">Year</th>
                            <th class="border-b border-[#420b2b] px-4 py-3 font-semibold">Title</th>
                            <th class="border-b border-[#420b2b] px-4 py-3 font-semibold">School / Place</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="row in milestones"
                            :key="row.year + row.title"
                            class="even:bg-[#fdeef4]"
                        >
                            <td class="border-t border-[#420b2b]/20 px-4 py-3 font-medium text-slate-900">{{ row.year }}</td>
                            <td class="border-t border-[#420b2b]/20 px-4 py-3 text-slate-700">{{ row.title }}</td>
                            <td class="border-t border-[#420b2b]/20 px-4 py-3 text-slate-700">{{ row.place }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>
