<template>
    <span
        v-if="href && disabled"
        :class="[buttonClasses, 'opacity-50 cursor-not-allowed']"
    >
        <Spinner v-if="loading" class="w-4 h-4 mr-2" />
        <slot />
    </span>
    <Link
        v-else-if="href"
        :href="href"
        :class="buttonClasses"
    >
        <Spinner v-if="loading" class="w-4 h-4 mr-2" />
        <slot />
    </Link>
    <button
        v-else
        :type="type"
        :class="buttonClasses"
        :disabled="disabled || loading"
    >
        <Spinner v-if="loading" class="w-4 h-4 mr-2" />
        <slot />
    </button>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import Spinner from './Spinner.vue';

const props = defineProps({
    type: {
        type: String,
        default: 'button',
    },
    variant: {
        type: String,
        default: 'primary',
        validator: (value) => ['primary', 'secondary', 'danger', 'ghost'].includes(value),
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value),
    },
    href: String,
    disabled: Boolean,
    loading: Boolean,
});

const baseClasses = 'inline-flex items-center justify-center font-medium rounded-lg transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

const variantClasses = {
    primary: 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500 dark:bg-blue-600 dark:hover:bg-blue-700',
    secondary: 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600',
    danger: 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 dark:bg-red-600 dark:hover:bg-red-700',
    ghost: 'text-gray-700 hover:bg-gray-100 focus:ring-gray-500 dark:text-gray-300 dark:hover:bg-gray-800',
};

const sizeClasses = {
    sm: 'px-3 py-1.5 text-xs',
    md: 'px-4 py-2 text-sm',
    lg: 'px-6 py-3 text-base',
};

const buttonClasses = computed(() => {
    return [
        baseClasses,
        variantClasses[props.variant],
        sizeClasses[props.size],
    ].join(' ');
});
</script>
