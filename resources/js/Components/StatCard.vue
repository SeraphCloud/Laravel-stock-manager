<template>
    <div :class="[
        'bg-white dark:bg-gray-800 rounded-xl shadow-sm border p-6 transition-all duration-200',
        alert
            ? 'border-red-300 dark:border-red-700 bg-red-50 dark:bg-red-900/10'
            : 'border-gray-200 dark:border-gray-700'
    ]">
        <div class="flex items-center">
            <div :class="[
                'shrink-0 rounded-lg p-3',
                iconBgColor
            ]">
                <component :is="iconComponent" class="w-6 h-6" :class="iconColor" />
            </div>
            <div class="ml-4 flex-1">
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    {{ title }}
                </p>
                <p :class="[
                    'text-2xl font-bold',
                    alert ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white'
                ]">
                    {{ value }}
                </p>
            </div>
            <div v-if="alert" class="shrink-0">
                <ExclamationTriangleIcon class="w-5 h-5 text-red-500" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import {
    CubeIcon, BeakerIcon, ExclamationTriangleIcon, ShoppingCartIcon,
    CurrencyDollarIcon, TruckIcon, UsersIcon, TagIcon, CogIcon,
    ArrowsRightLeftIcon, HomeIcon, ChartBarIcon
} from '@heroicons/vue/24/outline';

const props = defineProps({
    title: {
        type: String,
        required: true,
    },
    value: {
        type: [String, Number],
        required: true,
    },
    icon: {
        type: String,
        required: true,
    },
    color: {
        type: String,
        default: 'blue',
        validator: (value) => ['blue', 'green', 'yellow', 'red', 'purple', 'gray'].includes(value),
    },
    alert: {
        type: Boolean,
        default: false,
    },
});

const icons = {
    CubeIcon,
    BeakerIcon,
    ExclamationTriangleIcon,
    ShoppingCartIcon,
    CurrencyDollarIcon,
    TruckIcon,
    UsersIcon,
    TagIcon,
    CogIcon,
    ArrowsRightLeftIcon,
    HomeIcon,
    ChartBarIcon,
};

const iconComponent = computed(() => icons[props.icon] || CubeIcon);

const colorClasses = {
    blue: { bg: 'bg-blue-100 dark:bg-blue-900/30', text: 'text-blue-600 dark:text-blue-400' },
    green: { bg: 'bg-green-100 dark:bg-green-900/30', text: 'text-green-600 dark:text-green-400' },
    yellow: { bg: 'bg-yellow-100 dark:bg-yellow-900/30', text: 'text-yellow-600 dark:text-yellow-400' },
    red: { bg: 'bg-red-100 dark:bg-red-900/30', text: 'text-red-600 dark:text-red-400' },
    purple: { bg: 'bg-purple-100 dark:bg-purple-900/30', text: 'text-purple-600 dark:text-purple-400' },
    gray: { bg: 'bg-gray-100 dark:bg-gray-700', text: 'text-gray-600 dark:text-gray-400' },
};

const iconBgColor = computed(() => colorClasses[props.color].bg);
const iconColor = computed(() => colorClasses[props.color].text);
</script>
