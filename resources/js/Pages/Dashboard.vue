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
    pendingTasksCount: {
        type: Number,
        required: true,
    },
    myPendingTasksCount: {
        type: Number,
        required: true,
    },
    progressTasksCount: {
        type: Number,
        required: true,
    },
    myProgressTasksCount: {
        type: Number,
        required: true,
    },
    completedTasksCount: {
        type: Number,
        required: true,
    },
    myCompletedTasksCount: {
        type: Number,
        required: true,
    },
    activeTasks: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div
                class="mx-auto max-w-7xl sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2"
            >
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-amber-500 text-2xl font-semibold">
                            Pending Tasks
                        </h3>
                        <p class="text-xl mt-4">
                            <span class="mr-2">{{ myPendingTasksCount }}</span
                            >/<span class="ml-2">{{ pendingTasksCount }}</span>
                        </p>
                    </div>
                </div>
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-blue-500 text-2xl font-semibold">
                            In Progress Tasks
                        </h3>
                        <p class="text-xl mt-4">
                            <span class="mr-2">{{ myProgressTasksCount }}</span
                            >/<span class="ml-2">{{ progressTasksCount }}</span>
                        </p>
                    </div>
                </div>
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-green-500 text-2xl font-semibold">
                            Completed Tasks
                        </h3>
                        <p class="text-xl mt-4">
                            <span class="mr-2">{{ myCompletedTasksCount }}</span
                            >/<span class="ml-2">{{
                                completedTasksCount
                            }}</span>
                        </p>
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
                        <h3 class="text-gray-200 text-xl font-semibold mb-4">
                            My Active Tasks
                        </h3>

                        <div class="overflow-auto">
                            <table
                                class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
                            >
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b-2 border-gray-500"
                                >
                                    <tr>
                                        <th class="px-3 py-3">ID</th>
                                        <th class="px-3 py-3">Image</th>
                                        <th class="px-3 py-3">Project Name</th>
                                        <th class="px-3 py-3">Name</th>
                                        <th class="px-3 py-3">Status</th>
                                        <th class="px-3 py-3">Priority</th>
                                        <th class="px-3 py-3">Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="task in activeTasks.data"
                                        :key="task.id"
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                                    >
                                        <td class="px-3 py-2">
                                            {{ task.id }}
                                        </td>
                                        <td class="px-3 py-2">
                                            <img
                                                :src="task.image_path"
                                                alt=""
                                                width="60"
                                            />
                                        </td>
                                        <td
                                            class="px-3 py-2 text-gray-100 hover:underline"
                                        >
                                            <Link
                                                :href="
                                                    route(
                                                        'project.show',
                                                        task.project.id
                                                    )
                                                "
                                            >
                                                {{ task.project.name }}
                                            </Link>
                                        </td>
                                        <td
                                            class="px-3 py-2 text-gray-100 hover:underline"
                                        >
                                            <Link
                                                :href="
                                                    route('task.show', task.id)
                                                "
                                            >
                                                {{ task.name }}
                                            </Link>
                                        </td>
                                        <td class="px-3 py-2">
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
                                        </td>
                                        <td class="px-3 py-2">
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
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ task.due_date }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
