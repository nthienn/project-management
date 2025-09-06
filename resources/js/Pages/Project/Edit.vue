<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import SelectInput from "@/Components/SelectInput.vue";
import TextInput from "@/Components/TextInput.vue";
import TextAreaInput from "@/Components/TextAreaInput.vue";
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";

defineProps({
    project: {
        type: Object,
        required: true,
    },
});

const project = usePage().props.project;

const form = useForm({
    image: null,
    name: project.name || "",
    description: project.description || "",
    due_date: project.due_date || "",
    status: project.status || "",
    _method: "PUT",
});

const submit = () => {
    form.post(route("project.update", project.id), {
        onSuccess: () => {
            alert(`Project ${form.name} updated successfully!`);
        },
    });
};
</script>

<template>
    <Head :title="['Edit Project - ' + project.name]" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Edit Project - {{ project.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <form
                            @submit.prevent="submit"
                            class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg"
                        >
                            <div class="mb-4">
                                <img
                                    v-if="project.image_path"
                                    :src="project.image_path"
                                    alt=""
                                    class="w-full h-64 object-cover"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    for="project_image_path"
                                    value="Project Image"
                                />
                                <TextInput
                                    @change="
                                        (e) => (form.image = e.target.files[0])
                                    "
                                    type="file"
                                    id="project_image_path"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.image"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="project_name"
                                    value="Project Name"
                                />
                                <TextInput
                                    v-model="form.name"
                                    type="text"
                                    id="project_name"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.name"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="project_description"
                                    value="Project Description"
                                />
                                <TextAreaInput
                                    v-model="form.description"
                                    id="project_description"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.description"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="project_due_date"
                                    value="Project Deadline"
                                />
                                <TextInput
                                    v-model="form.due_date"
                                    type="date"
                                    id="project_due_date"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.due_date"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="project_status"
                                    value="Project Status"
                                />
                                <SelectInput
                                    v-model="form.status"
                                    id="project_status"
                                    class="mt-1 block w-full"
                                >
                                    <option value="">Select Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="in_progress">
                                        In Progress
                                    </option>
                                    <option value="completed">Completed</option>
                                </SelectInput>
                                <InputError
                                    :message="form.errors.status"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4 text-right">
                                <Link
                                    :href="route('project.index')"
                                    class="bg-gray-100 py-1 px-3 text-gray-800 rounded shadow transition-all hover:bg-gray-200 mr-2"
                                >
                                    Cancel
                                </Link>
                                <button
                                    class="bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600"
                                >
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
