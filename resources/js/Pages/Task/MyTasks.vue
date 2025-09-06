<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import TasksTable from "./TasksTable.vue";
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    tasks: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="My Tasks" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    My Tasks
                </h2>
                <Link
                    :href="route('task.create')"
                    class="bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600"
                >
                    Create New Task
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <TasksTable :tasks="tasks" route-name="task.my-tasks" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
