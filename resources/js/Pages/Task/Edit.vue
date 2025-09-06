<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import SelectInput from "@/Components/SelectInput.vue";
import TextInput from "@/Components/TextInput.vue";
import TextAreaInput from "@/Components/TextAreaInput.vue";
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";

defineProps({
    task: {
        type: Object,
        required: true,
    },
    projects: {
        type: Object,
        required: true,
    },
    users: {
        type: Object,
        required: true,
    },
});

const task = usePage().props.task;

const form = useForm({
    project_id: task.project_id || "",
    image: null,
    name: task.name || "",
    description: task.description || "",
    due_date: task.due_date || "",
    status: task.status || "",
    priority: task.priority || "",
    assigned_user_id: task.assigned_user_id || "",
    _method: "PUT",
});

const submit = () => {
    form.post(route("task.update", task.id), {
        onSuccess: () => {
            alert(`Task ${form.name} updated successfully!`);
        },
    });
};
</script>

<template>
    <Head :title="['Edit Task - ' + task.name]" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Edit Task - {{ task.name }}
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
                                    v-if="task.image_path"
                                    :src="task.image_path"
                                    alt=""
                                    class="w-full h-64 object-cover"
                                />
                            </div>
                            <div>
                                <InputLabel
                                    for="task_project_id"
                                    value="Project"
                                />
                                <SelectInput
                                    v-model="form.project_id"
                                    id="task_project_id"
                                    class="mt-1 block w-full"
                                >
                                    <option value="">Select Project</option>
                                    <option
                                        v-for="project in projects.data"
                                        :key="project.id"
                                        :value="project.id"
                                    >
                                        {{ project.name }}
                                    </option>
                                </SelectInput>
                                <InputError
                                    :message="form.errors.project_id"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="task_image_path"
                                    value="Task Image"
                                />
                                <TextInput
                                    @change="
                                        (e) => (form.image = e.target.files[0])
                                    "
                                    type="file"
                                    id="task_image_path"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.image"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel for="task_name" value="Task Name" />
                                <TextInput
                                    v-model="form.name"
                                    type="text"
                                    id="task_name"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.name"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="task_description"
                                    value="Task Description"
                                />
                                <TextAreaInput
                                    v-model="form.description"
                                    id="task_description"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.description"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="task_due_date"
                                    value="Task Deadline"
                                />
                                <TextInput
                                    v-model="form.due_date"
                                    type="date"
                                    id="task_due_date"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.due_date"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="task_status"
                                    value="Task Status"
                                />
                                <SelectInput
                                    v-model="form.status"
                                    id="task_status"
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
                            <div class="mt-4">
                                <InputLabel
                                    for="task_priority"
                                    value="Task Priority"
                                />
                                <SelectInput
                                    v-model="form.priority"
                                    id="task_priority"
                                    class="mt-1 block w-full"
                                >
                                    <option value="">Select Priority</option>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </SelectInput>
                                <InputError
                                    :message="form.errors.priority"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="task_assigned_user"
                                    value="Assigned User"
                                />
                                <SelectInput
                                    v-model="form.assigned_user_id"
                                    id="task_assigned_user"
                                    class="mt-1 block w-full"
                                >
                                    <option value="">Select User</option>
                                    <option
                                        v-for="user in users.data"
                                        :key="user.id"
                                        :value="user.id"
                                    >
                                        {{ user.name }}
                                    </option>
                                </SelectInput>
                                <InputError
                                    :message="form.errors.assigned_user_id"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4 text-right">
                                <Link
                                    :href="route('task.index')"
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
