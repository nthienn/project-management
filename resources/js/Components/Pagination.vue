<script setup>
import { Link, usePage } from "@inertiajs/vue3";

defineProps({
    links: {
        type: Array,
        required: true,
    },
});

const getLinkWithParams = (url) => {
    if (!url) return "";

    const urlObj = new URL(url);
    const currentParams = new URLSearchParams(usePage().props.query);
    const pageParam = urlObj.searchParams.get("page");

    currentParams.delete("page");
    urlObj.search = currentParams.toString();

    if (pageParam) {
        urlObj.searchParams.set("page", pageParam);
    }

    return urlObj.toString();
};
</script>

<template>
    <nav class="text-center mt-4">
        <Link
            as="button"
            preserveScroll
            v-for="link in links"
            :key="link.label"
            :href="getLinkWithParams(link.url)"
            :disabled="link.active || !link.url"
            :class="[
                'inline-block py-2 px-3 rounded-lg text-gray-200 text-xs ',
                link.active ? 'bg-gray-950' : ' ',
                !link.url
                    ? '!text-gray-500 cursor-not-allowed'
                    : 'hover:bg-gray-950',
            ]"
        >
            <span v-html="link.label"></span>
        </Link>
    </nav>
</template>
