<template>
    <AuthenticatedLayout>
        <Head title="Clientes" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Clientes</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Gerencie os clientes do sistema
                    </p>
                </div>
                <Button href="/customers/create" variant="primary">
                    <PlusIcon class="w-4 h-4 mr-2" />
                    Novo Cliente
                </Button>
            </div>

            <!-- Customers Table -->
            <Card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Código</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Contato</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="customer in customers.data" :key="customer.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ customer.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ customer.code }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    <div v-if="customer.email">{{ customer.email }}</div>
                                    <div v-if="customer.phone" class="text-xs">{{ customer.phone }}</div>
                                    <div v-if="!customer.email && !customer.phone">-</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <Button :href="`/customers/${customer.id}/edit`" variant="ghost" size="sm">
                                            <PencilIcon class="w-4 h-4" />
                                        </Button>
                                        <Button variant="ghost" size="sm" @click="confirmDelete(customer)">
                                            <TrashIcon class="w-4 h-4 text-red-500" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="customers.data.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum cliente encontrado
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="customers.meta && customers.meta.last_page > 1" class="mt-4 flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Mostrando {{ customers.meta.from }} a {{ customers.meta.to }} de {{ customers.meta.total }} resultados
                    </p>
                    <div class="flex space-x-1">
                        <Button
                            v-for="link in customers.meta.links"
                            :key="link.label"
                            :href="link.url"
                            variant="ghost"
                            size="sm"
                            :disabled="!link.url"
                            :class="link.active ? 'bg-blue-50 text-blue-600 dark:bg-blue-900 dark:text-blue-200' : ''"
                        >
                            <span v-html="link.label"></span>
                        </Button>
                    </div>
                </div>
            </Card>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                    Confirmar Exclusão
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                    Tem certeza que deseja excluir o cliente <strong>{{ selectedCustomer?.name }}</strong>?
                    Esta ação não pode ser desfeita.
                </p>
                <div class="flex justify-end space-x-3">
                    <Button variant="secondary" @click="showDeleteModal = false">
                        Cancelar
                    </Button>
                    <Button variant="danger" :loading="deleting" @click="deleteCustomer">
                        Excluir
                    </Button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/solid';

const props = defineProps({
    customers: {
        type: Object,
        required: true,
    },
});

const showDeleteModal = ref(false);
const selectedCustomer = ref(null);
const deleting = ref(false);

const confirmDelete = (customer) => {
    selectedCustomer.value = customer;
    showDeleteModal.value = true;
};

const deleteCustomer = () => {
    if (!selectedCustomer.value) return;

    deleting.value = true;
    router.delete(`/customers/${selectedCustomer.value.id}`, {
        onSuccess: () => {
            showDeleteModal.value = false;
            selectedCustomer.value = null;
            deleting.value = false;
        },
        onError: () => {
            deleting.value = false;
        },
    });
};
</script>
