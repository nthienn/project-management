<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import Pagination from "@/Components/Pagination.vue";
import TextInput from "@/Components/TextInput.vue";
import TableHeading from "@/Components/TableHeading.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import { reactive, ref } from "vue";

defineProps({
    users: {
        type: Object,
        required: true,
    },
});

const searchName = ref(usePage().props.query.name || "");
const searchEmail = ref(usePage().props.query.email || "");
const sortField = ref(usePage().props.query.sort_field || "created_at");
const sortDirection = ref(usePage().props.query.sort_direction || "desc");

const queryParams = reactive({
    name: searchName.value,
    email: searchEmail.value,
    sort_field: sortField.value,
    sort_direction: sortDirection.value,
});

const updateData = () => {
    const cleanedParams = {};

    if (queryParams.name) {
        cleanedParams.name = queryParams.name;
    }

    if (queryParams.email) {
        cleanedParams.email = queryParams.email;
    }

    if (queryParams.sort_field) {
        cleanedParams.sort_field = queryParams.sort_field;
    }

    if (queryParams.sort_direction) {
        cleanedParams.sort_direction = queryParams.sort_direction;
    }

    router.get(route("user.index"), cleanedParams, {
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

const deleteUser = (user) => {
    if (confirm(`Are you sure you want to delete the user: ${user.name}?`)) {
        router.delete(route("user.destroy", user.id), {
            onSuccess: () => {
                alert(`User ${user.name} deleted successfully!`);
            },
            preserveScroll: true,
            preserveState: true,
            replace: true,
        });
    }
};
</script>

<template>
    <Head title="Users" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2
                    class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
                >
                    Users
                </h2>
                <Link
                    :href="route('user.create')"
                    class="bg-emerald-500 py-1 px-3 text-white rounded shadow transition-all hover:bg-emerald-600"
                >
                    Create New User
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
                                            column="email"
                                            :sort-field="queryParams.sort_field"
                                            :sort-direction="
                                                queryParams.sort_direction
                                            "
                                            @sort-changed="sortChanged"
                                        >
                                            Email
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
                                        <th class="px-3 py-3">Actions</th>
                                    </tr>
                                </thead>
                                <thead
                                    class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b-2 border-gray-500"
                                >
                                    <tr class="text-nowrap">
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3">
                                            <TextInput
                                                class="w-full"
                                                placeholder="User Name"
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
                                            <TextInput
                                                class="w-full"
                                                placeholder="User Email"
                                                v-model="searchEmail"
                                                @keypress.enter="
                                                    searchFieldChanged(
                                                        'email',
                                                        searchEmail
                                                    )
                                                "
                                            />
                                        </th>
                                        <th class="px-3 py-3"></th>
                                        <th class="px-3 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="user in users.data"
                                        :key="user.id"
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                                    >
                                        <td class="px-3 py-2">
                                            {{ user.id }}
                                        </td>
                                        <td class="px-3 py-2 text-gray-100">
                                            {{ user.name }}
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ user.email }}
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ user.created_at }}
                                        </td>
                                        <td class="px-3 py-2 text-nowrap">
                                            <Link
                                                :href="
                                                    route('user.edit', user.id)
                                                "
                                                class="font-medium text-blue-600 dark:text-blue-500 hover:underline mx-1"
                                            >
                                                Edit
                                            </Link>
                                            <button
                                                @click="deleteUser(user)"
                                                class="font-medium text-red-600 dark:text-red-500 hover:underline mx-1"
                                            >
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <Pagination :links="users.meta.links" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
