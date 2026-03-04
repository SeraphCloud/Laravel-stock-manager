<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900">
        <div class="max-w-md w-full bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    Stock Manager
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Faça login para continuar
                </p>
            </div>

            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Email
                    </label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        placeholder="seu@email.com"
                    />
                    <p v-if="errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ errors.email }}
                    </p>
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Senha
                    </label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        placeholder="••••••••"
                    />
                    <p v-if="errors.password" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ errors.password }}
                    </p>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center">
                        <input
                            v-model="form.remember"
                            type="checkbox"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                        />
                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                            Lembrar-me
                        </span>
                    </label>
                </div>

                <button
                    type="submit"
                    :disabled="processing"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="processing">Entrando...</span>
                    <span v-else>Entrar</span>
                </button>

                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Não tem uma conta?
                        <a href="/register" class="text-blue-600 hover:text-blue-700 font-medium">
                            Cadastre-se
                        </a>
                    </p>
                </div>

                <p v-if="errors.root" class="mt-4 text-sm text-red-600 dark:text-red-400 text-center">
                    {{ errors.root }}
                </p>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const processing = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const errors = ref({
    email: '',
    password: '',
    root: '',
});

const submit = async () => {
    processing.value = true;
    errors.value = { email: '', password: '', root: '' };

    try {
        form.post('/auth/login', {
            onFinish: () => {
                processing.value = false;
            },
            onError: (err) => {
                if (err.email) errors.value.email = err.email;
                if (err.password) errors.value.password = err.password;
                if (err.root) errors.value.root = err.root;
            },
        });
    } catch (e) {
        processing.value = false;
        errors.value.root = 'Erro ao fazer login. Tente novamente.';
    }
};
</script>
