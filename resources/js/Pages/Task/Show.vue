<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import {
    TASK_STATUS_CLASS_MAP,
    TASK_STATUS_TEXT_MAP,
    TASK_PRIORITY_CLASS_MAP,
    TASK_PRIORITY_TEXT_MAP,
} from "@/constant";

defineProps({
    task: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="task.name" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    {{ task.name }}
                </h2>
                <Link
                    :href="route('task.edit', task.id)"
                    class="bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600"
                >
                    Edit Task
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
                                :src="task.image_path"
                                alt=""
                                class="w-full h-64 object-cover"
                            />
                        </div>
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="grid gap-1 grid-cols-2 mt-2">
                                <div>
                                    <div>
                                        <label class="font-bold text-lg">
                                            Task ID
                                        </label>
                                        <p class="mt-1">{{ task.id }}</p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Task Name
                                        </label>
                                        <p class="mt-1">{{ task.name }}</p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Task Status
                                        </label>
                                        <p class="mt-1">
                                            <span
                                                :class="[
                                                    'px-2 py-1 rounded text-white',
                                                    TASK_STATUS_CLASS_MAP[
                                                        task.status
                                                    ],
                                                ]"
                                            >
                                                {{
                                                    TASK_STATUS_TEXT_MAP[
                                                        task.status
                                                    ]
                                                }}
                                            </span>
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Task Priority
                                        </label>
                                        <p class="mt-1">
                                            <span
                                                :class="[
                                                    'px-2 py-1 rounded text-white',
                                                    TASK_PRIORITY_CLASS_MAP[
                                                        task.priority
                                                    ],
                                                ]"
                                            >
                                                {{
                                                    TASK_PRIORITY_TEXT_MAP[
                                                        task.priority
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
                                            {{ task.created_by.name }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <div>
                                        <label class="font-bold text-lg">
                                            Due Date
                                        </label>
                                        <p class="mt-1">
                                            {{ task.due_date }}
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Create Date
                                        </label>
                                        <p class="mt-1">
                                            {{ task.created_at }}
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Updated By
                                        </label>
                                        <p class="mt-1">
                                            {{ task.updated_by.name }}
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Project
                                        </label>
                                        <p class="mt-1">
                                            <Link
                                                :href="
                                                    route(
                                                        'project.show',
                                                        task.project.id
                                                    )
                                                "
                                                class="hover:underline"
                                            >
                                                {{ task.project.name }}
                                            </Link>
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <label class="font-bold text-lg">
                                            Assigned User
                                        </label>
                                        <p class="mt-1">
                                            {{ task.assigned_user.name }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="font-bold text-lg">
                                    Task Description
                                </label>
                                <p class="mt-1">{{ task.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
