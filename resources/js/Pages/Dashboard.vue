<template>
    <AuthenticatedLayout>
        <Head title="Dashboard" />

        <div class="space-y-6">
            <!-- Page Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Visão geral do sistema de gerenciamento de estoque
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <StatCard
                    title="Produtos"
                    :value="stats.total_products"
                    icon="CubeIcon"
                    color="blue"
                />
                <StatCard
                    title="Materiais"
                    :value="stats.total_materials"
                    icon="BeakerIcon"
                    color="purple"
                />
                <StatCard
                    title="Estoque Baixo"
                    :value="stats.low_stock_count"
                    icon="ExclamationTriangleIcon"
                    :color="stats.low_stock_count > 0 ? 'red' : 'green'"
                    :alert="stats.low_stock_count > 0"
                />
                <StatCard
                    title="Compras Pendentes"
                    :value="stats.pending_purchases"
                    icon="ShoppingCartIcon"
                    color="yellow"
                />
                <StatCard
                    title="Vendas Pendentes"
                    :value="stats.pending_sales"
                    icon="CurrencyDollarIcon"
                    color="green"
                />
            </div>

            <!-- Recent Movements -->
            <Card title="Movimentações Recentes">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Item</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Qtd</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Motivo</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="movement in recent_movements" :key="movement.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ formatDate(movement.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ movement.stockable?.name || 'N/A' }}
                                    <span v-if="movement.stockable?.sku" class="text-gray-500 dark:text-gray-400 text-xs block">
                                        {{ movement.stockable.sku }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="[
                                        'px-2 py-1 text-xs font-medium rounded-full',
                                        movement.type === 'in'
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'
                                            : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                                    ]">
                                        {{ movement.type === 'in' ? 'Entrada' : 'Saída' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ movement.quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ movement.reason }}
                                    <span v-if="movement.reference" class="text-xs block">
                                        Ref: {{ movement.reference }}
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="recent_movements.length === 0">
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhuma movimentação registrada
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </Card>

            <!-- Quick Actions -->
            <Card title="Ações Rápidas">
                <div class="flex flex-wrap gap-3">
                    <Button href="/products/create" variant="primary">
                        <PlusIcon class="w-4 h-4 mr-2" />
                        Novo Produto
                    </Button>
                    <Button href="/purchase-orders/create" variant="secondary">
                        <ShoppingCartIcon class="w-4 h-4 mr-2" />
                        Nova Compra
                    </Button>
                    <Button href="/sale-orders/create" variant="secondary">
                        <CurrencyDollarIcon class="w-4 h-4 mr-2" />
                        Nova Venda
                    </Button>
                    <Button href="/production-orders/create" variant="secondary">
                        <CogIcon class="w-4 h-4 mr-2" />
                        Nova Produção
                    </Button>
                </div>
            </Card>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import {
    CubeIcon, BeakerIcon, ExclamationTriangleIcon,
    ShoppingCartIcon, CurrencyDollarIcon, PlusIcon, CogIcon
} from '@heroicons/vue/24/solid';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';
import StatCard from '@/Components/StatCard.vue';

const props = defineProps({
    stats: Object,
    recent_movements: Array,
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
