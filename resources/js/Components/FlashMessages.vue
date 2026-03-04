<template>
    <div class="space-y-2 mb-6">
        <!-- Success Message -->
        <div
            v-if="visibleMessages.success"
            class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-start"
        >
            <CheckCircleIcon class="w-5 h-5 mr-2 mt-0.5 shrink-0" />
            <div class="flex-1">
                <p class="text-sm font-medium">{{ visibleMessages.success }}</p>
            </div>
            <button
                @click="dismiss('success')"
                class="text-green-600 hover:text-green-800"
            >
                <XMarkIcon class="w-4 h-4" />
            </button>
        </div>

        <!-- Error Message -->
        <div
            v-if="visibleMessages.error"
            class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-start"
        >
            <XCircleIcon class="w-5 h-5 mr-2 mt-0.5 shrink-0" />
            <div class="flex-1">
                <p class="text-sm font-medium">{{ visibleMessages.error }}</p>
            </div>
            <button
                @click="dismiss('error')"
                class="text-red-600 hover:text-red-800"
            >
                <XMarkIcon class="w-4 h-4" />
            </button>
        </div>

        <!-- Warning Message -->
        <div
            v-if="visibleMessages.warning"
            class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg flex items-start"
        >
            <ExclamationTriangleIcon class="w-5 h-5 mr-2 mt-0.5 shrink-0" />
            <div class="flex-1">
                <p class="text-sm font-medium">{{ visibleMessages.warning }}</p>
            </div>
            <button
                @click="dismiss('warning')"
                class="text-yellow-600 hover:text-yellow-800"
            >
                <XMarkIcon class="w-4 h-4" />
            </button>
        </div>

        <!-- Info Message -->
        <div
            v-if="visibleMessages.info"
            class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg flex items-start"
        >
            <InformationCircleIcon class="w-5 h-5 mr-2 mt-0.5 shrink-0" />
            <div class="flex-1">
                <p class="text-sm font-medium">{{ visibleMessages.info }}</p>
            </div>
            <button
                @click="dismiss('info')"
                class="text-blue-600 hover:text-blue-800"
            >
                <XMarkIcon class="w-4 h-4" />
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import {
    CheckCircleIcon,
    XCircleIcon,
    ExclamationTriangleIcon,
    InformationCircleIcon,
    XMarkIcon
} from '@heroicons/vue/24/solid';

const page = usePage();

// Track dismissed messages locally
const dismissed = ref(new Set());

// Reset dismissed when flash messages change
watch(() => page.props.flash, () => {
    dismissed.value.clear();
}, { deep: true });

const visibleMessages = computed(() => ({
    success: dismissed.value.has('success') ? null : page.props.flash?.success,
    error: dismissed.value.has('error') ? null : page.props.flash?.error,
    warning: dismissed.value.has('warning') ? null : page.props.flash?.warning,
    info: dismissed.value.has('info') ? null : page.props.flash?.info,
}));

const dismiss = (type) => {
    dismissed.value.add(type);
};
</script>
