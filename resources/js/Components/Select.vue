<template>
    <div>
        <label v-if="label" :for="id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </label>
        <select
            :id="id"
            :value="modelValue"
            :required="required"
            :disabled="disabled"
            :class="[
                'block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm',
                error ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : '',
                disabled ? 'opacity-50 cursor-not-allowed bg-gray-100 dark:bg-gray-800' : '',
            ]"
            @change="$emit('update:modelValue', $event.target.value)"
        >
            <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
            <option
                v-for="option in normalizedOptions"
                :key="option.value"
                :value="option.value"
            >
                {{ option.label }}
            </option>
        </select>
        <p v-if="error" class="mt-1 text-sm text-red-600">{{ error }}</p>
        <p v-else-if="help" class="mt-1 text-sm text-gray-500">{{ help }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    id: String,
    label: String,
    modelValue: [String, Number],
    options: {
        type: Array,
        default: () => [],
    },
    placeholder: String,
    required: Boolean,
    disabled: Boolean,
    error: String,
    help: String,
});

defineEmits(['update:modelValue']);

const id = computed(() => props.id || `select-${Math.random().toString(36).substr(2, 9)}`);

const normalizedOptions = computed(() => {
    return props.options.map(option => {
        if (typeof option === 'string') {
            return { value: option, label: option };
        }
        if (typeof option === 'object' && option !== null) {
            return {
                value: option.value ?? option.id ?? option,
                label: option.label ?? option.name ?? option.title ?? option,
            };
        }
        return { value: option, label: option };
    });
});
</script>
