<script setup>
import Pagination from "@/Components/Pagination.vue";
import TextInput from "@/Components/TextInput.vue";
import SelectInput from "@/Components/SelectInput.vue";
import TableHeading from "@/Components/TableHeading.vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import { reactive, ref } from "vue";
import {
    TASK_STATUS_CLASS_MAP,
    TASK_STATUS_TEXT_MAP,
    TASK_PRIORITY_CLASS_MAP,
    TASK_PRIORITY_TEXT_MAP,
} from "@/constant";

const props = defineProps({
    tasks: {
        type: Object,
        required: true,
    },
    routeName: {
        type: String,
        required: false,
        default: "task.index",
    },
    projectId: {
        type: [Number, String],
        required: false,
        default: null,
    },
    hideColumn: {
        type: Boolean,
        required: false,
        default: false,
    },
});

const searchName = ref(usePage().props.query.name || "");
const selectedStatus = ref(usePage().props.query.status || "");
const selectedPriority = ref(usePage().props.query.priority || "");
const sortField = ref(usePage().props.query.sort_field || "created_at");
const sortDirection = ref(usePage().props.query.sort_direction || "desc");

const queryParams = reactive({
    name: searchName.value,
    status: selectedStatus.value,
    priority: selectedPriority.value,
    sort_field: sortField.value,
    sort_direction: sortDirection.value,
});

const updateData = () => {
    const cleanedParams = {};

    for (const key in queryParams) {
        if (queryParams[key]) {
            cleanedParams[key] = queryParams[key];
        }
    }

    if (props.projectId) {
        router.get(route(props.routeName, props.projectId), cleanedParams, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    } else {
        router.get(route(props.routeName), cleanedParams, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    }
};

const searchFieldChanged = (field, value) => {
    if (value) {
        queryParams[field] = value;
    } else {
        delete queryParams[field];
    }

    updateData();
};

const sortChanged = (field) => {
    if (queryParams.sort_field === field) {
        queryParams.sort_direction =
            queryParams.sort_direction === "asc" ? "desc" : "asc";
    } else {
        queryParams.sort_field = field;
        queryParams.sort_direction = "asc";
    }

    updateData();
};

const deleteTask = (task) => {
    if (confirm(`Are you sure you want to delete the task: ${task.name}?`)) {
        router.delete(route("task.destroy", task.id), {
            onSuccess: () => {
                alert(`Task: ${task.name} deleted successfully!`);
            },
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    }
};
</script>

<template>
    <div class="overflow-auto">
        <table
            class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
        >
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b-2 border-gray-500"
            >
                <tr class="text-nowrap">
                    <TableHeading
                        column="id"
                        :sort-field="queryParams.sort_field"
                        :sort-direction="queryParams.sort_direction"
                        @sort-changed="sortChanged"
                    >
                        ID
                    </TableHeading>
                    <th class="px-3 py-3">Image</th>
                    <th class="px-3 py-3" v-if="!hideColumn">Project Name</th>
                    <TableHeading
                        column="name"
                        :sort-field="queryParams.sort_field"
                        :sort-direction="queryParams.sort_direction"
                        @sort-changed="sortChanged"
                    >
                        Name
                    </TableHeading>
                    <TableHeading
                        column="status"
                        :sort-field="queryParams.sort_field"
                        :sort-direction="queryParams.sort_direction"
                        @sort-changed="sortChanged"
                    >
                        Status
                    </TableHeading>
                    <TableHeading
                        column="priority"
                        :sort-field="queryParams.sort_field"
                        :sort-direction="queryParams.sort_direction"
                        @sort-changed="sortChanged"
                    >
                        Priority
                    </TableHeading>
                    <TableHeading
                        column="created_at"
                        :sort-field="queryParams.sort_field"
                        :sort-direction="queryParams.sort_direction"
                        @sort-changed="sortChanged"
                    >
                        Created Date
                    </TableHeading>
                    <TableHeading
                        column="due_date"
                        :sort-field="queryParams.sort_field"
                        :sort-direction="queryParams.sort_direction"
                        @sort-changed="sortChanged"
                    >
                        Due Date
                    </TableHeading>
                    <th class="px-3 py-3">Created By</th>
                    <th class="px-3 py-3">Assigned</th>
                    <th class="px-3 py-3">Actions</th>
                </tr>
            </thead>
            <thead
                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b-2 border-gray-500"
            >
                <tr class="text-nowrap">
                    <th class="px-3 py-3"></th>
                    <th class="px-3 py-3"></th>
                    <th class="px-3 py-3" v-if="!hideColumn"></th>
                    <th class="px-3 py-3">
                        <TextInput
                            class="w-full"
                            placeholder="Task Name"
                            v-model="searchName"
                            @keypress.enter="
                                searchFieldChanged('name', searchName)
                            "
                        />
                    </th>
                    <th class="px-3 py-3">
                        <SelectInput
                            class="w-full"
                            v-model="selectedStatus"
                            @change="
                                searchFieldChanged('status', selectedStatus)
                            "
                        >
                            <option value="">Status</option>
                            <option value="pending">Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                        </SelectInput>
                    </th>
                    <th class="px-3 py-3">
                        <SelectInput
                            class="w-full"
                            v-model="selectedPriority"
                            @change="
                                searchFieldChanged('priority', selectedPriority)
                            "
                        >
                            <option value="">Priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </SelectInput>
                    </th>
                    <th class="px-3 py-3"></th>
                    <th class="px-3 py-3"></th>
                    <th class="px-3 py-3"></th>
                    <th class="px-3 py-3"></th>
                    <th class="px-3 py-3"></th>
                </tr>
            </thead>
            <tbody>
                <tr
                    v-for="task in tasks.data"
                    :key="task.id"
                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                >
                    <td class="px-3 py-2">
                        {{ task.id }}
                    </td>
                    <td class="px-3 py-2">
                        <img :src="task.image_path" alt="" width="60" />
                    </td>
                    <td class="px-3 py-2 text-gray-100" v-if="!hideColumn">
                        {{ task.project.name }}
                    </td>
                    <td class="px-3 py-2 text-gray-100 hover:underline">
                        <Link :href="route('task.show', task.id)">
                            {{ task.name }}
                        </Link>
                    </td>
                    <td class="px-3 py-2 text-nowrap">
                        <span
                            :class="[
                                'px-2 py-1 rounded text-white',
                                TASK_STATUS_CLASS_MAP[task.status],
                            ]"
                        >
                            {{ TASK_STATUS_TEXT_MAP[task.status] }}
                        </span>
                    </td>
                    <td class="px-3 py-2">
                        <span
                            :class="[
                                'px-2 py-1 rounded text-white',
                                TASK_PRIORITY_CLASS_MAP[task.priority],
                            ]"
                        >
                            {{ TASK_PRIORITY_TEXT_MAP[task.priority] }}
                        </span>
                    </td>
                    <td class="px-3 py-2">
                        {{ task.created_at }}
                    </td>
                    <td class="px-3 py-2">
                        {{ task.due_date }}
                    </td>
                    <td class="px-3 py-2">
                        {{ task.created_by.name }}
                    </td>
                    <td class="px-3 py-2">
                        {{ task.assigned_user.name }}
                    </td>
                    <td class="px-3 py-2 text-nowrap">
                        <Link
                            :href="route('task.edit', task.id)"
                            class="font-medium text-blue-600 dark:text-blue-500 hover:underline mx-1"
                        >
                            Edit
                        </Link>
                        <button
                            @click="deleteTask(task)"
                            class="font-medium text-red-600 dark:text-red-500 hover:underline mx-1"
                        >
                            Delete
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <Pagination :links="tasks.meta.links" />
</template>
