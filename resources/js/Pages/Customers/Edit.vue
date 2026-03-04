<template>
    <AuthenticatedLayout>
        <Head :title="`Editar ${customer.name}`" />

        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Editar Cliente</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Atualize as informações de {{ customer.name }}
                </p>
            </div>

            <!-- Form -->
            <Card>
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <Input
                            v-model="form.name"
                            label="Nome"
                            :required="true"
                            :error="form.errors.name"
                            placeholder="Nome do cliente"
                        />
                        <Input
                            v-model="form.code"
                            label="Código"
                            :required="true"
                            :error="form.errors.code"
                            placeholder="Código único do cliente"
                        />
                        <Input
                            v-model="form.email"
                            type="email"
                            label="E-mail"
                            :error="form.errors.email"
                            placeholder="email@exemplo.com"
                        />
                        <Input
                            v-model="form.phone"
                            label="Telefone"
                            :error="form.errors.phone"
                            placeholder="(00) 00000-0000"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Endereço
                        </label>
                        <textarea
                            v-model="form.address"
                            rows="3"
                            class="block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                            :class="{ 'border-red-300 focus:border-red-500 focus:ring-red-500': form.errors.address }"
                            placeholder="Endereço completo do cliente"
                        ></textarea>
                        <p v-if="form.errors.address" class="mt-1 text-sm text-red-600">{{ form.errors.address }}</p>
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <Button type="button" variant="secondary" @click="$inertia.get('/customers')">
                            Cancelar
                        </Button>
                        <Button type="submit" variant="primary" :loading="form.processing">
                            <PencilIcon v-if="!form.processing" class="w-4 h-4 mr-2" />
                            Atualizar Cliente
                        </Button>
                    </div>
                </form>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Input from '@/Components/Input.vue';
import Button from '@/Components/Button.vue';
import { PencilIcon } from '@heroicons/vue/24/solid';

const props = defineProps({
    customer: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.customer.name || '',
    code: props.customer.code || '',
    email: props.customer.email || '',
    phone: props.customer.phone || '',
    address: props.customer.address || '',
    _method: 'PUT',
});

const submit = () => {
    form.post(`/customers/${props.customer.id}`, {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
