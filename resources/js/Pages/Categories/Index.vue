<template>
    <AuthenticatedLayout>
        <Head title="Categorias" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Categorias</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Gerencie as categorias dos produtos
                    </p>
                </div>
                <Button href="/categories/create" variant="primary">
                    <PlusIcon class="w-4 h-4 mr-2" />
                    Nova Categoria
                </Button>
            </div>

            <!-- Categories Table -->
            <Card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Descrição</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Produtos</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="category in categories.data" :key="category.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ category.name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-xs truncate">
                                    {{ category.description || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ category.products_count || 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <Button :href="`/categories/${category.id}/edit`" variant="ghost" size="sm">
                                            <PencilIcon class="w-4 h-4" />
                                        </Button>
                                        <Button variant="ghost" size="sm" @click="confirmDelete(category)">
                                            <TrashIcon class="w-4 h-4 text-red-500" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="categories.data.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhuma categoria encontrada
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="categories.meta && categories.meta.last_page > 1" class="mt-4 flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Mostrando {{ categories.meta.from }} a {{ categories.meta.to }} de {{ categories.meta.total }} resultados
                    </p>
                    <div class="flex space-x-1">
                        <Button
                            v-for="link in categories.meta.links"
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
                    Tem certeza que deseja excluir a categoria <strong>{{ selectedCategory?.name }}</strong>?
                    Esta ação não pode ser desfeita.
                </p>
                <div class="flex justify-end space-x-3">
                    <Button variant="secondary" @click="showDeleteModal = false">
                        Cancelar
                    </Button>
                    <Button variant="danger" :loading="deleting" @click="deleteCategory">
                        Excluir
                    </Button>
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

const props = defineProps({
    categories: Object,
});

const showDeleteModal = ref(false);
const selectedCategory = ref(null);
const deleting = ref(false);

const confirmDelete = (category) => {
    selectedCategory.value = category;
    showDeleteModal.value = true;
};

const deleteCategory = () => {
    if (selectedCategory.value) {
        deleting.value = true;
        router.delete(`/categories/${selectedCategory.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                selectedCategory.value = null;
                deleting.value = false;
            },
            onError: () => {
                deleting.value = false;
            },
        });
    }
};
</script>
