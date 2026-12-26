<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref, shallowRef } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
};

type ProjectFormData = Omit<Project, 'id'> & { project_url: string };
const props = defineProps<{
    projects: Project[];
}>();

const emptyProject = (): ProjectFormData => ({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

const createForm = useForm<ProjectFormData>(emptyProject());
const editForm = shallowRef(useForm<ProjectFormData>(emptyProject()));
const showCreateForm = ref(false);
const editingProjectId = ref<number | null>(null);
const deletingProjectId = ref<number | null>(null);

function createProject(): void {
    createForm.post('/dashboard/projects', {
        preserveScroll: true,
        onSuccess: () => {
            createForm.reset();
            showCreateForm.value = false;
        },
    });
}

function beginEditing(project: Project): void {
    editingProjectId.value = project.id;
    editForm.value.title = project.title;
    editForm.value.description = project.description;
    editForm.value.category = project.category;
    editForm.value.project_url = project.project_url ?? '';
    editForm.value.clearErrors();
}

function cancelEditing(): void {
    editingProjectId.value = null;
    editForm.value.reset();
    editForm.value.clearErrors();
}

function updateProject(projectId: number): void {
    editForm.value.put(`/dashboard/projects/${projectId}`, {
        preserveScroll: true,
        onSuccess: cancelEditing,
    });
}

function deleteProject(project: Project): void {
    if (window.confirm(`Delete "${project.title}"? This cannot be undone.`)) {
        router.delete(`/dashboard/projects/${project.id}`, {
            preserveScroll: true,
            onStart: () => (deletingProjectId.value = project.id),
            onFinish: () => (deletingProjectId.value = null),
        });
    }
}
</script>

<template>
    <Head title="Manage Projects" />

    <div
        class="mx-auto flex h-full w-full max-w-7xl min-w-0 flex-1 flex-col gap-6 bg-[#0a0a0a] p-4 text-[#f5f5f0] sm:p-6 md:p-8"
    >
        <div class="flex flex-col items-center gap-4 text-center">
            <Heading
                class="mb-0 text-center text-[#d4af37]"
                title="Manage Projects"
            />
            <Button
                type="button"
                variant="outline"
                class="h-10 border-[#d4af37] bg-[#0a0a0a] px-4 text-[#d4af37] hover:bg-[#111111] hover:text-[#d4af37]"
                @click="showCreateForm = !showCreateForm"
            >
                {{ showCreateForm ? 'Cancel' : '+ Add Project' }}
            </Button>
        </div>

        <section
            v-if="showCreateForm"
            class="rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] shadow-sm sm:p-6"
        >
            <h2 class="mb-4 text-lg font-semibold text-[#d4af37]">
                Add a project
            </h2>

            <form
                @submit.prevent="createProject"
                class="grid grid-cols-1 gap-4 sm:grid-cols-2"
            >
                <div class="grid gap-2">
                    <Label for="create-title" class="text-[#d4af37]">
                        Title
                    </Label>
                    <Input
                        id="create-title"
                        v-model="createForm.title"
                        name="title"
                        required
                        class="border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                    />
                    <InputError :message="createForm.errors.title" />
                </div>

                <div class="grid gap-2">
                    <Label for="create-category" class="text-[#d4af37]">
                        Category
                    </Label>
                    <Input
                        id="create-category"
                        v-model="createForm.category"
                        name="category"
                        required
                        class="border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                    />
                    <InputError :message="createForm.errors.category" />
                </div>

                <div class="grid gap-2 sm:col-span-2">
                    <Label for="create-description" class="text-[#d4af37]">
                        Description
                    </Label>
                    <textarea
                        id="create-description"
                        v-model="createForm.description"
                        name="description"
                        rows="3"
                        required
                        class="min-h-24 w-full rounded-md border border-[#d4af37] bg-[#0a0a0a] px-3 py-2 text-sm text-[#f5f5f0] shadow-xs outline-none placeholder:text-[#777777] focus-visible:ring-[3px] focus-visible:ring-[#d4af37]/50"
                    ></textarea>
                    <InputError :message="createForm.errors.description" />
                </div>

                <div class="grid gap-2 sm:col-span-2">
                    <Label for="create-project-url" class="text-[#d4af37]">
                        Project URL (optional)
                    </Label>
                    <Input
                        id="create-project-url"
                        v-model="createForm.project_url"
                        name="project_url"
                        type="url"
                        placeholder="https://example.com"
                        class="border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                    />
                    <InputError :message="createForm.errors.project_url" />
                </div>

                <div class="sm:col-span-2">
                    <Button
                        type="submit"
                        :disabled="createForm.processing"
                        class="h-10 w-full bg-[#d4af37] px-4 text-[#0a0a0a] hover:bg-[#d4af37]/90 sm:w-auto"
                    >
                        Add project
                    </Button>
                </div>
            </form>
        </section>

        <section
            class="rounded-xl border border-[#d4af37] bg-[#111111] text-[#f5f5f0] shadow-sm"
        >
            <div class="border-b border-[#d4af37] p-4 sm:p-6">
                <h2 class="text-lg font-semibold text-[#d4af37]">Projects</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-[#0a0a0a] text-[#d4af37]">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">
                                Title
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">
                                Category
                            </th>
                            <th class="px-4 py-3 font-medium">Description</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">
                                Link
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="props.projects.length === 0">
                            <td
                                colspan="5"
                                class="px-4 py-8 text-center text-[#777777]"
                            >
                                No projects yet. Add one above to get started.
                            </td>
                        </tr>

                        <template
                            v-for="project in props.projects"
                            :key="project.id"
                        >
                            <tr
                                v-if="editingProjectId !== project.id"
                                class="border-t border-[#d4af37] align-top"
                            >
                                <td class="break-words px-4 py-4 font-medium">
                                    {{ project.title }}
                                </td>
                                <td class="break-words px-4 py-4">
                                    {{ project.category }}
                                </td>
                                <td class="max-w-md break-words whitespace-pre-wrap px-4 py-4 leading-6">
                                    {{ project.description }}
                                </td>
                                <td class="px-4 py-4">
                                    <a
                                        v-if="project.project_url"
                                        :href="project.project_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="break-all text-[#d4af37] underline-offset-4 hover:underline"
                                    >
                                        Open
                                    </a>
                                    <span v-else class="text-[#777777]">
                                        —
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-col gap-2 sm:flex-row">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            class="h-10 w-full border-[#d4af37] bg-[#0a0a0a] px-4 text-[#d4af37] hover:bg-[#111111] hover:text-[#d4af37] sm:w-auto"
                                            @click="beginEditing(project)"
                                        >
                                            Edit
                                        </Button>
                                        <Button
                                            type="button"
                                            class="h-10 w-full bg-[#d4af37] px-4 text-[#0a0a0a] hover:bg-[#d4af37]/90 sm:w-auto"
                                            :disabled="deletingProjectId === project.id"
                                            @click="deleteProject(project)"
                                        >
                                            Delete
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-else class="border-t border-[#d4af37]">
                                <td colspan="5" class="p-4">
                                    <form
                                        class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                                        @submit.prevent="updateProject(project.id)"
                                    >
                                        <div class="grid min-w-0 gap-2">
                                            <Label
                                                :for="`edit-title-${project.id}`"
                                                class="text-[#d4af37]"
                                            >
                                                Title
                                            </Label>
                                            <Input
                                                :id="`edit-title-${project.id}`"
                                                v-model="editForm.title"
                                                name="title"
                                                required
                                                class="w-full min-w-0 border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                                            />
                                            <InputError
                                                :message="editForm.errors.title"
                                            />
                                        </div>

                                        <div class="grid min-w-0 gap-2">
                                            <Label
                                                :for="`edit-category-${project.id}`"
                                                class="text-[#d4af37]"
                                            >
                                                Category
                                            </Label>
                                            <Input
                                                :id="`edit-category-${project.id}`"
                                                v-model="editForm.category"
                                                name="category"
                                                required
                                                class="w-full min-w-0 border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                                            />
                                            <InputError
                                                :message="editForm.errors.category"
                                            />
                                        </div>

                                        <div class="grid min-w-0 gap-2 sm:col-span-2">
                                            <Label
                                                :for="`edit-description-${project.id}`"
                                                class="text-[#d4af37]"
                                            >
                                                Description
                                            </Label>
                                            <textarea
                                                :id="`edit-description-${project.id}`"
                                                v-model="editForm.description"
                                                name="description"
                                                rows="3"
                                                required
                                                class="min-h-24 w-full min-w-0 rounded-md border border-[#d4af37] bg-[#0a0a0a] px-3 py-2 text-sm text-[#f5f5f0] shadow-xs outline-none placeholder:text-[#777777] focus-visible:ring-[3px] focus-visible:ring-[#d4af37]/50"
                                            ></textarea>
                                            <InputError
                                                :message="editForm.errors.description"
                                            />
                                        </div>

                                        <div class="grid min-w-0 gap-2 sm:col-span-2">
                                            <Label
                                                :for="`edit-project-url-${project.id}`"
                                                class="text-[#d4af37]"
                                            >
                                                Project URL (optional)
                                            </Label>
                                            <Input
                                                :id="`edit-project-url-${project.id}`"
                                                v-model="editForm.project_url"
                                                name="project_url"
                                                type="url"
                                                placeholder="https://example.com"
                                                class="w-full min-w-0 border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                                            />
                                            <InputError
                                                :message="editForm.errors.project_url"
                                            />
                                        </div>

                                        <div class="flex flex-col gap-2 sm:col-span-2 sm:flex-row">
                                            <Button
                                                type="submit"
                                                :disabled="editForm.processing"
                                                class="h-10 w-full bg-[#d4af37] px-4 text-[#0a0a0a] hover:bg-[#d4af37]/90 sm:w-auto"
                                            >
                                                Save changes
                                            </Button>
                                            <Button
                                                type="button"
                                                variant="outline"
                                                class="h-10 w-full border-[#d4af37] bg-[#0a0a0a] px-4 text-[#d4af37] hover:bg-[#111111] hover:text-[#d4af37] sm:w-auto"
                                                @click="cancelEditing"
                                            >
                                                Cancel
                                            </Button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</template>
