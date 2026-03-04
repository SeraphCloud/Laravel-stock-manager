<template>
    <AuthenticatedLayout>
        <Head :title="product.name" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ product.name }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        SKU: {{ product.sku }}
                    </p>
                </div>
                <div class="flex space-x-2">
                    <Button :href="`/products/${product.id}/edit`" variant="secondary">
                        <PencilIcon class="w-4 h-4 mr-2" />
                        Editar
                    </Button>
                    <Button href="/products" variant="ghost">
                        Voltar
                    </Button>
                </div>
            </div>

            <!-- Product Details -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Info -->
                <Card title="Informações do Produto" class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Nome</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ product.name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">SKU</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ product.sku }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Categoria</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ product.category?.name || 'Sem categoria' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Unidade</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ product.unit }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Preço de Venda</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                R$ {{ formatPrice(product.selling_price) }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Status</label>
                            <span :class="[
                                'px-2 py-1 text-xs font-medium rounded-full',
                                product.is_active
                                    ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                    : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                            ]">
                                {{ product.is_active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </div>
                    </div>
                    <div v-if="product.description" class="mt-6">
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Descrição</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ product.description }}</p>
                    </div>
                </Card>

                <!-- Stock Info -->
                <Card title="Estoque">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Quantidade Atual</label>
                            <p class="mt-1 text-2xl font-bold" :class="getStockClass()">
                                {{ product.current_quantity }} {{ product.unit }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Estoque Mínimo</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ product.minimum_stock }} {{ product.unit }}
                            </p>
                        </div>
                        <div v-if="product.current_quantity <= product.minimum_stock" class="p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                            <div class="flex items-center">
                                <ExclamationTriangleIcon class="w-5 h-5 text-red-500 mr-2" />
                                <span class="text-sm text-red-800 dark:text-red-200">Estoque baixo!</span>
                            </div>
                        </div>
                    </div>
                </Card>
            </div>

            <!-- Raw Materials -->
            <Card v-if="product.raw_materials && product.raw_materials.length > 0" title="Matérias-Primas Utilizadas">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nome</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Quantidade</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Unidade</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="material in product.raw_materials" :key="material.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ material.name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ material.pivot?.quantity || material.quantity || 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ material.unit }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>

            <!-- Metadata -->
            <Card title="Informações do Sistema" class="opacity-75">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Criado em:</span>
                        <span class="ml-2 text-gray-900 dark:text-white">{{ formatDate(product.created_at) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 dark:text-gray-400">Última atualização:</span>
                        <span class="ml-2 text-gray-900 dark:text-white">{{ formatDate(product.updated_at) }}</span>
                    </div>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import { PencilIcon, ExclamationTriangleIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const formatPrice = (price) => {
    if (!price) return '0,00';
    return Number(price).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleString('pt-BR');
};

const getStockClass = () => {
    if (props.product.current_quantity <= 0) {
        return 'text-red-600 dark:text-red-400';
    }
    if (props.product.current_quantity <= props.product.minimum_stock) {
        return 'text-yellow-600 dark:text-yellow-400';
    }
    return 'text-green-600 dark:text-green-400';
};
</script>
