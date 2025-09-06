<script setup>
import { ChevronDownIcon, ChevronUpIcon } from "@heroicons/vue/16/solid";

defineProps({
    column: {
        type: String,
        required: true,
    },
    sortField: {
        type: String,
        required: true,
    },
    sortDirection: {
        type: String,
        required: true,
    },
});

defineEmits(["sort-changed"]);
</script>

<template>
    <th @click="$emit('sort-changed', column)">
        <div
            class="px-3 py-3 flex items-center justify-between gap-1 cursor-pointer"
        >
            <slot />
            <div>
                <ChevronUpIcon
                    :class="[
                        'w-4',
                        sortField === column && sortDirection === 'asc'
                            ? 'text-white'
                            : '',
                    ]"
                />
                <ChevronDownIcon
                    :class="[
                        'w-4 -mt-2',
                        sortField === column && sortDirection === 'desc'
                            ? 'text-white'
                            : '',
                    ]"
                />
            </div>
        </div>
    </th>
</template>
