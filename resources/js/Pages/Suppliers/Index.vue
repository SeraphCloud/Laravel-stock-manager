<template>
    <AuthenticatedLayout>
        <Head title="Fornecedores" />

        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Fornecedores</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Gerencie seus fornecedores
                    </p>
                </div>
                <Button href="/suppliers/create" variant="primary">
                    <PlusIcon class="w-4 h-4 mr-2" />
                    Novo Fornecedor
                </Button>
            </div>

            <Card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Código</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Telefone</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="supplier in suppliers.data" :key="supplier.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ supplier.code }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ supplier.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ supplier.email || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ supplier.phone || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <Button :href="`/suppliers/${supplier.id}/edit`" variant="ghost" size="sm">
                                            <PencilIcon class="w-4 h-4" />
                                        </Button>
                                        <Button variant="ghost" size="sm" @click="confirmDelete(supplier)">
                                            <TrashIcon class="w-4 h-4 text-red-500" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="suppliers.data.length === 0">
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">Nenhum fornecedor encontrado</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>
        </div>

        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Confirmar Exclusão</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Deseja excluir o fornecedor <strong>{{ selectedSupplier?.name }}</strong>?</p>
                <div class="flex justify-end space-x-3">
                    <Button variant="secondary" @click="showDeleteModal = false">Cancelar</Button>
                    <Button variant="danger" :loading="deleting" @click="deleteSupplier">Excluir</Button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { PlusIcon, PencilIcon, TrashIcon } from '@heroicons/vue/24/solid';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({ suppliers: Object });

const showDeleteModal = ref(false);
const selectedSupplier = ref(null);
const deleting = ref(false);

const confirmDelete = (supplier) => {
    selectedSupplier.value = supplier;
    showDeleteModal.value = true;
};

const deleteSupplier = () => {
    if (selectedSupplier.value) {
        deleting.value = true;
        router.delete(`/suppliers/${selectedSupplier.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                selectedSupplier.value = null;
                deleting.value = false;
            },
            onError: () => { deleting.value = false; },
        });
    }
};
</script>
