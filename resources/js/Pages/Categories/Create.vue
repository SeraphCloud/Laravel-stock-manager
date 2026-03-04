<template>
    <AuthenticatedLayout>
        <Head title="Nova Categoria" />

        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Nova Categoria</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Cadastre uma nova categoria para organizar seus produtos
                </p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit">
                <Card>
                    <div class="space-y-6">
                        <Input
                            v-model="form.name"
                            label="Nome"
                            placeholder="Nome da categoria"
                            :error="form.errors.name"
                            required
                        />

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Descrição
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="4"
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                placeholder="Descrição da categoria..."
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>
                    </div>

                    <template #footer>
                        <div class="flex justify-end space-x-3">
                            <Button type="button" variant="secondary" href="/categories">
                                Cancelar
                            </Button>
                            <Button type="submit" variant="primary" :loading="form.processing">
                                Salvar Categoria
                            </Button>
                        </div>
                    </template>
                </Card>
            </form>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Input from '@/Components/Input.vue';
import Button from '@/Components/Button.vue';

const form = useForm({
    name: '',
    description: '',
});

const submit = () => {
    form.post('/categories', {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
