<template>
    <AuthenticatedLayout>
        <Head title="Produtos" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Produtos</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Gerencie seu catálogo de produtos
                    </p>
                </div>
                <Button href="/products/create" variant="primary">
                    <PlusIcon class="w-4 h-4 mr-2" />
                    Novo Produto
                </Button>
            </div>

            <!-- Filters -->
            <Card>
                <div class="flex flex-col sm:flex-row gap-4">
                    <Input
                        v-model="filters.search"
                        type="text"
                        placeholder="Buscar por nome ou SKU..."
                        class="flex-1"
                    />
                    <Select
                        v-model="filters.category"
                        :options="categories"
                        placeholder="Todas as categorias"
                        class="sm:w-64"
                    />
                    <Button variant="secondary" @click="resetFilters">
                        Limpar
                    </Button>
                </div>
            </Card>

            <!-- Products Table -->
            <Card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">SKU</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Categoria</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Preço</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estoque</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="product in products.data" :key="product.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ product.sku }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ product.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ product.category?.name || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ formatCurrency(product.selling_price) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="[
                                        'px-2 py-1 text-xs font-medium rounded-full',
                                        product.current_quantity <= product.minimum_stock
                                            ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                                            : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                    ]">
                                        {{ product.current_quantity }} {{ product.unit }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <Button :href="`/products/${product.id}`" variant="ghost" size="sm">
                                            <EyeIcon class="w-4 h-4" />
                                        </Button>
                                        <Button :href="`/products/${product.id}/edit`" variant="ghost" size="sm">
                                            <PencilIcon class="w-4 h-4" />
                                        </Button>
                                        <Button variant="ghost" size="sm" @click="confirmDelete(product)">
                                            <TrashIcon class="w-4 h-4 text-red-500" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="products.data.length === 0">
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhum produto encontrado
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="products.meta && products.meta.last_page > 1" class="mt-4 flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Mostrando {{ products.meta.from }} a {{ products.meta.to }} de {{ products.meta.total }} resultados
                    </p>
                    <div class="flex space-x-1">
                        <Button
                            v-for="link in products.meta.links"
                            :key="link.label"
                            :href="link.url"
                            variant="ghost"
                            size="sm"
                            :disabled="!link.url"
                            :class="link.active ? 'bg-blue-50 text-blue-600 dark:bg-blue-900 dark:text-blue-200' : ''"
                        >
                            {{ decodeHtmlEntities(link.label) }}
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
                    Tem certeza que deseja excluir o produto <strong>{{ selectedProduct?.name }}</strong>?
                    Esta ação não pode ser desfeita.
                </p>
                <div class="flex justify-end space-x-3">
                    <Button variant="secondary" @click="showDeleteModal = false">
                        Cancelar
                    </Button>
                    <Button variant="danger" :loading="deleting" @click="deleteProduct">
                        Excluir
                    </Button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import {
    PlusIcon, EyeIcon, PencilIcon, TrashIcon
} from '@heroicons/vue/24/outline';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Input from '@/Components/Input.vue';
import Select from '@/Components/Select.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
});

const filters = ref({
    search: props.filters?.search || '',
    category: props.filters?.category || '',
});

const showDeleteModal = ref(false);
const selectedProduct = ref(null);
const deleting = ref(false);

const formatCurrency = (value) => {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(value);
};

const applyFilters = debounce(() => {
    router.get('/products', filters.value, {
        preserveState: true,
        preserveScroll: true,
    });
}, 300);

const resetFilters = () => {
    filters.value = {
        search: '',
        category: '',
    };
    applyFilters();
};

watch(filters, () => {
    applyFilters();
}, { deep: true });

const confirmDelete = (product) => {
    selectedProduct.value = product;
    showDeleteModal.value = true;
};

const deleteProduct = () => {
    if (selectedProduct.value) {
        deleting.value = true;
        router.delete(`/products/${selectedProduct.value.id}`, {
            onSuccess: () => {
                showDeleteModal.value = false;
                selectedProduct.value = null;
                deleting.value = false;
            },
            onError: () => {
                deleting.value = false;
            },
        });
    }
};

// Safely decode HTML entities without using v-html
const decodeHtmlEntities = (text) => {
    if (!text) return '';
    const entities = {
        '&laquo;': '«',
        '&raquo;': '»',
        '&lt;': '<',
        '&gt;': '>',
        '&amp;': '&',
        '&quot;': '"',
        '&#039;': "'",
    };
    return text.replace(/&[a-z]+;|&#[0-9]+;/g, (match) => entities[match] || match);
};
</script>
