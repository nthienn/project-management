<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";

defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const user = usePage().props.user;

const form = useForm({
    name: user.name || "",
    email: user.email || "",
    password: "",
    password_confirmation: "",
    _method: "PUT",
});

const submit = () => {
    form.post(route("user.update", user.id), {
        onSuccess: () => {
            alert(`User ${form.name} updated successfully!`);
        },
    });
};
</script>

<template>
    <Head :title="['Edit User - ' + user.name]" />

    <AuthenticatedLayout>
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Edit User - {{ user.name }}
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
                            <div class="mt-4">
                                <InputLabel for="user_name" value="Name" />
                                <TextInput
                                    v-model="form.name"
                                    type="text"
                                    id="user_name"
                                    class="mt-1 block w-full"
                                    autofocus
                                />
                                <InputError
                                    :message="form.errors.name"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel for="user_email" value="Email" />
                                <TextInput
                                    v-model="form.email"
                                    type="email"
                                    id="user_email"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.email"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="user_password"
                                    value="Password"
                                />
                                <TextInput
                                    v-model="form.password"
                                    type="password"
                                    id="user_password"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.password"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4">
                                <InputLabel
                                    for="user_password_confirmation"
                                    value="Confirm Password"
                                />
                                <TextInput
                                    v-model="form.password_confirmation"
                                    type="password"
                                    id="user_password_confirmation"
                                    class="mt-1 block w-full"
                                />
                                <InputError
                                    :message="form.errors.password_confirmation"
                                    class="mt-2"
                                />
                            </div>
                            <div class="mt-4 text-right">
                                <Link
                                    :href="route('user.index')"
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
