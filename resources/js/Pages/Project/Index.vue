<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import TextInput from "@/Components/TextInput.vue";
import SelectInput from "@/Components/SelectInput.vue";
import TableHeading from "@/Components/TableHeading.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import { reactive, ref } from "vue";
import { PROJECT_STATUS_CLASS_MAP, PROJECT_STATUS_TEXT_MAP } from "@/constant";

defineProps({
    projects: {
        type: Object,
        required: true,
    },
});

const searchName = ref(usePage().props.query.name || "");
const selectedStatus = ref(usePage().props.query.status || "");
const sortField = ref(usePage().props.query.sort_field || "created_at");
const sortDirection = ref(usePage().props.query.sort_direction || "desc");

const queryParams = reactive({
    name: searchName.value,
    status: selectedStatus.value,
    sort_field: sortField.value,
    sort_direction: sortDirection.value,
});

const updateData = () => {
    const cleanedParams = {};

    if (queryParams.name) {
        cleanedParams.name = queryParams.name;
    }

    if (queryParams.status) {
        cleanedParams.status = queryParams.status;
    }

    if (queryParams.sort_field) {
        cleanedParams.sort_field = queryParams.sort_field;
    }

    if (queryParams.sort_direction) {
        cleanedParams.sort_direction = queryParams.sort_direction;
    }

    router.get(route("project.index"), cleanedParams, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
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

const deleteProject = (project) => {
    if (
        confirm(`Are you sure you want to delete the project: ${project.name}?`)
    ) {
        router.delete(route("project.destroy", project.id), {
            onSuccess: () => {
                alert(`Project ${project.name} deleted successfully!`);
            },
            preserveScroll: true,
            preserveState: true,
            replace: true,
        });
    }
};
</script>

<template>
    <Head title="Projects" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    Projects
                </h2>
                <Link
                    :href="route('project.create')"
                    class="bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600"
                >
                    Create New Project
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div
                    class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800"
                >
                    <div class="p-6 text-gray-900 dark:text-gray-100">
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
                                            :sort-direction="
                                                queryParams.sort_direction
                                            "
                                            @sort-changed="sortChanged"
                                        >
                                            ID
                                        </TableHeading>
                                        <th class="px-3 py-3">Image</th>
                                        <TableHeading
                                            column="name"
                                            :sort-field="queryParams.sort_field"
                                            :sort-direction="
                                                queryParams.sort_direction
                                            "
                                            @sort-changed="sortChanged"
                                        >
                                            Name
                                        </TableHeading>
                                        <TableHeading
                                            column="status"
                                            :sort-field="queryParams.sort_field"
                                            :sort-direction="
                                                queryParams.sort_direction
                                            "
                                            @sort-changed="sortChanged"
                                        >
                                            Status
                                        </TableHeading>
                                        <TableHeading
                                            column="created_at"
                                            :sort-field="queryParams.sort_field"
                                            :sort-direction="
                                                queryParams.sort_direction
                                            "
                                            @sort-changed="sortChanged"
                                        >
                                            Created Date
                                        </TableHeading>
                                        <TableHeading
                                            column="due_date"
                                            :sort-field="queryParams.sort_field"
                                            :sort-direction="
                                                queryParams.sort_direction
                                            "
                                            @sort-changed="sortChanged"
                                        >
                                            Due Date
                                        </TableHeading>
                                        <th class="px-3 py-3">Created By</th>
                                        <th class="px-3 py-3">Actions</th>
                                    </tr>
                                </thead>
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b-2 border-gray-500"
                                >
                                    <tr class="text-nowrap">
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3">
                                            <TextInput
                                                class="w-full"
                                                placeholder="Project Name"
                                                v-model="searchName"
                                                @keypress.enter="
                                                    searchFieldChanged(
                                                        'name',
                                                        searchName
                                                    )
                                                "
                                            />
                                        </th>
                                        <th class="px-3 py-3">
                                            <SelectInput
                                                class="w-full"
                                                v-model="selectedStatus"
                                                @change="
                                                    searchFieldChanged(
                                                        'status',
                                                        selectedStatus
                                                    )
                                                "
                                            >
                                                <option value="">
                                                    Select Status
                                                </option>
                                                <option value="pending">
                                                    Pending
                                                </option>
                                                <option value="in_progress">
                                                    In Progress
                                                </option>
                                                <option value="completed">
                                                    Completed
                                                </option>
                                            </SelectInput>
                                        </th>
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="project in projects.data"
                                        :key="project.id"
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                                    >
                                        <td class="px-3 py-2">
                                            {{ project.id }}
                                        </td>
                                        <td class="px-3 py-2">
                                            <img
                                                :src="project.image_path"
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
                                                        project.id
                                                    )
                                                "
                                            >
                                                {{ project.name }}
                                            </Link>
                                        </td>
                                        <td class="px-3 py-2">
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
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ project.created_at }}
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ project.due_date }}
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ project.created_by.name }}
                                        </td>
                                        <td class="px-3 py-2 text-nowrap">
                                            <Link
                                                :href="
                                                    route(
                                                        'project.edit',
                                                        project.id
                                                    )
                                                "
                                                class="font-medium text-blue-600 dark:text-blue-500 hover:underline mx-1"
                                            >
                                                Edit
                                            </Link>
                                            <button
                                                @click="deleteProject(project)"
                                                class="font-medium text-red-600 dark:text-red-500 hover:underline mx-1"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="projects.meta.links" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
