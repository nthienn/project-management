<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import TasksTable from "../Task/TasksTable.vue";
import { Head, Link } from "@inertiajs/vue3";
import { PROJECT_STATUS_CLASS_MAP, PROJECT_STATUS_TEXT_MAP } from "@/constant";

defineProps({
    project: {
        type: Object,
        required: true,
    },
    tasks: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="project.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    {{ project.name }}
                </h2>
                <Link
                    :href="route('project.edit', project.id)"
                    class="bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600"
                >
                    Edit Project
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div>
                            <img
                                :src="project.image_path"
                                alt=""
                                class="w-full h-64 object-cover"
                            />
                        </div>
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="grid gap-1 grid-cols-2 mt-2">
                                <div>
                                    <div>
                                        <label class="font-bold text-lg">
                                            Project ID
                                        </label>
                                        <p class="mt-1">{{ project.id }}</p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Project Name
                                        </label>
                                        <p class="mt-1">{{ project.name }}</p>
                                    </div>

                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Project Status
                                        </label>
                                        <p class="mt-1">
                                            <span
                                                :class="[
                                                    'px-2 py-1 rounded text-white',
                                                    PROJECT_STATUS_CLASS_MAP[
                                                        project.status
                                                    ],
                                                ]"
                                            >
                                                {{
                                                    PROJECT_STATUS_TEXT_MAP[
                                                        project.status
                                                    ]
                                                }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Created By
                                        </label>
                                        <p class="mt-1">
                                            {{ project.created_by.name }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <div>
                                        <label class="font-bold text-lg">
                                            Due Date
                                        </label>
                                        <p class="mt-1">
                                            {{ project.due_date }}
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Create Date
                                        </label>
                                        <p class="mt-1">
                                            {{ project.created_at }}
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Updated By
                                        </label>
                                        <p class="mt-1">
                                            {{ project.updated_by.name }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="font-bold text-lg">
                                    Project Description
                                </label>
                                <p class="mt-1">{{ project.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pb-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <TasksTable
                            :tasks="tasks"
                            route-name="project.show"
                            :project-id="project.id"
                            :hide-column="true"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
