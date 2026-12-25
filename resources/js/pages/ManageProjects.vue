<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type PortfolioProject, type SharedData } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { CheckCircle2, ExternalLink, FolderKanban, Pencil, Plus, Trash2, X } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface ProjectFields {
    [key: string]: string;
    title: string;
    category: string;
    tech_stack: string;
    thumbnail_path: string;
    project_url: string;
    description: string;
}

interface FormKitHandle {
    setErrors: (formErrors: string[], inputErrors?: Record<string, string | string[]>) => void;
    reset: (value?: unknown) => void;
}

defineProps<{
    projects: PortfolioProject[];
}>();

const page = usePage<SharedData>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Manage Projects', href: '/admin/projects' },
];

const blankFields = (): ProjectFields => ({
    title: '',
    category: 'Web Development',
    tech_stack: '',
    thumbnail_path: '',
    project_url: '',
    description: '',
});

const selectedProjectId = ref<number | null>(null);
const draft = ref<ProjectFields>(blankFields());
const saving = ref(false);
const validationErrors = ref<Record<string, string>>({});

const isEditMode = computed(() => selectedProjectId.value !== null);
const notice = computed(() => page.props.notice ?? null);

function editProject(item: PortfolioProject): void {
    selectedProjectId.value = item.id;
    validationErrors.value = {};
    draft.value = {
        title: item.title,
        category: item.category,
        tech_stack: item.tech_stack ?? '',
        thumbnail_path: item.thumbnail_path ?? '',
        project_url: item.project_url ?? '',
        description: item.description,
    };

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function clearEdit(): void {
    selectedProjectId.value = null;
    validationErrors.value = {};
    draft.value = blankFields();
}

function saveProject(fields: ProjectFields, node?: FormKitHandle): void {
    saving.value = true;
    validationErrors.value = {};

    const callbacks = {
        preserveScroll: true,
        onSuccess: () => {
            selectedProjectId.value = null;
            draft.value = blankFields();
            node?.reset(blankFields());
        },
        onError: (errors: Record<string, string>) => {
            validationErrors.value = errors;
            node?.setErrors([], errors);
        },
        onFinish: () => {
            saving.value = false;
        },
    };

    if (selectedProjectId.value !== null) {
        router.put(route('projects.edit', { project: selectedProjectId.value }), fields, callbacks);
    } else {
        router.post(route('projects.create'), fields, callbacks);
    }
}

function removeProject(item: PortfolioProject): void {
    if (!window.confirm(`Remove "${item.title}" from your portfolio?`)) {
        return;
    }

    router.delete(route('projects.remove', { project: item.id }), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Manage Projects</h1>
                    <p class="text-sm text-muted-foreground">
                        Add, update, or remove projects shown on Trixi's public portfolio.
                    </p>
                </div>

                <Link
                    href="/"
                    class="inline-flex items-center gap-2 self-start rounded-lg border px-4 py-2 text-sm font-medium transition hover:bg-accent"
                >
                    <ExternalLink class="size-4" />
                    Open Public Portfolio
                </Link>
            </div>

            <div
                v-if="notice"
                role="status"
                class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-300"
            >
                <CheckCircle2 class="size-4 shrink-0" />
                <span>{{ notice }}</span>
            </div>

            <div
                v-if="Object.keys(validationErrors).length > 0"
                role="alert"
                class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950/50 dark:text-red-300"
            >
                <p class="font-semibold">Please correct the following fields:</p>
                <ul class="mt-1 list-disc pl-5">
                    <li v-for="(msg, field) in validationErrors" :key="field">{{ msg }}</li>
                </ul>
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                <section class="rounded-xl border bg-card p-6 shadow-sm lg:col-span-5">
                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <Plus v-if="!isEditMode" class="size-5 text-[#420b2b] dark:text-pink-300" />
                            <Pencil v-else class="size-5 text-[#420b2b] dark:text-pink-300" />
                            <h2 class="text-lg font-semibold">
                                {{ isEditMode ? 'Edit Project' : 'New Project' }}
                            </h2>
                        </div>

                        <button
                            v-if="isEditMode"
                            type="button"
                            class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-xs font-medium text-muted-foreground hover:bg-accent"
                            @click="clearEdit"
                        >
                            <X class="size-3.5" />
                            Cancel
                        </button>
                    </div>

                    <FormKit
                        v-model="draft"
                        type="form"
                        :actions="false"
                        :incomplete-message="false"
                        @submit="saveProject"
                    >
                        <div class="space-y-4">
                            <FormKit
                                type="text"
                                name="title"
                                label="Project Title"
                                placeholder="e.g., Student Ulam Calculator"
                            />

                            <FormKit
                                type="select"
                                name="category"
                                label="Category"
                                :options="[
                                    'Web Development',
                                    'Graphic Design',
                                    'Class Activity',
                                    'Information Systems',
                                ]"
                            />

                            <FormKit
                                type="text"
                                name="tech_stack"
                                label="Tools / Technologies"
                                placeholder="e.g., HTML, CSS, JavaScript, Laravel"
                            />

                            <FormKit
                                type="url"
                                name="project_url"
                                label="Project Link (optional)"
                                placeholder="https://github.com/trixi302/ilola-project"
                            />

                            <FormKit
                                type="text"
                                name="thumbnail_path"
                                label="Thumbnail Path (optional)"
                                placeholder="/images/PORTFOLIO.png"
                            />

                            <FormKit
                                type="textarea"
                                name="description"
                                label="Description"
                                rows="4"
                                placeholder="Explain what this project is about..."
                            />

                            <button
                                type="submit"
                                :disabled="saving"
                                class="w-full rounded-lg bg-[#420b2b] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#5f123f] disabled:opacity-60"
                            >
                                {{ saving ? 'Saving...' : isEditMode ? 'Update Project' : 'Add Project' }}
                            </button>
                        </div>
                    </FormKit>
                </section>

                <section class="rounded-xl border bg-card p-6 shadow-sm lg:col-span-7">
                    <div class="mb-4 flex items-center gap-2">
                        <FolderKanban class="size-5 text-[#420b2b] dark:text-pink-300" />
                        <h2 class="text-lg font-semibold">Portfolio Projects ({{ projects.length }})</h2>
                    </div>

                    <div v-if="projects.length > 0" class="space-y-4">
                        <article
                            v-for="item in projects"
                            :key="item.id"
                            class="flex flex-col justify-between gap-4 rounded-xl border p-4 sm:flex-row sm:items-start"
                        >
                            <div class="min-w-0 flex-1 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-semibold">{{ item.title }}</h3>
                                    <span class="rounded-full bg-[#fdeef4] px-2.5 py-0.5 text-xs font-medium text-[#420b2b]">
                                        {{ item.category }}
                                    </span>
                                </div>
                                <p class="text-sm text-muted-foreground">{{ item.description }}</p>
                                <p v-if="item.tech_stack" class="text-xs text-muted-foreground">
                                    <strong>Tools:</strong> {{ item.tech_stack }}
                                </p>
                            </div>

                            <div class="flex shrink-0 items-center gap-2">
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-medium hover:bg-accent"
                                    @click="editProject(item)"
                                >
                                    <Pencil class="size-3.5" />
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:bg-red-950/50"
                                    @click="removeProject(item)"
                                >
                                    <Trash2 class="size-3.5" />
                                    Delete
                                </button>
                            </div>
                        </article>
                    </div>

                    <div v-else class="rounded-xl border border-dashed p-8 text-center text-sm text-muted-foreground">
                        No projects yet. Add one on the left!
                    </div>
                </section>
            </div>
        </div>
    </AppLayout>
</template>
