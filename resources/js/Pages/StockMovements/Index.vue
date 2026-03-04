<template>
    <AuthenticatedLayout>
        <Head title="Movimentações de Estoque" />

        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Movimentações de Estoque</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Histórico de entradas e saídas de estoque
                    </p>
                </div>
                <Button href="/stock-movements/create" variant="primary">
                    <PlusIcon class="w-4 h-4 mr-2" />
                    Nova Movimentação
                </Button>
            </div>

            <!-- Movements Table -->
            <Card>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Item</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Quantidade</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Motivo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Referência</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="movement in movements.data" :key="movement.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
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
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ movement.reason }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    {{ movement.reference || '-' }}
                                </td>
                            </tr>
                            <tr v-if="movements.data.length === 0">
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Nenhuma movimentação registrada
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="movements.meta && movements.meta.last_page > 1" class="mt-4 flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Mostrando {{ movements.meta.from }} a {{ movements.meta.to }} de {{ movements.meta.total }} resultados
                    </p>
                    <div class="flex space-x-1">
                        <Button
                            v-for="link in movements.meta.links"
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
    </AuthenticatedLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import { PlusIcon } from '@heroicons/vue/24/outline';
import AuthenticatedLayout from '@/Layouts/Authenticated.vue';
import Card from '@/Components/Card.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    movements: Object,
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
