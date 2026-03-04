<template>
    <AuthenticatedLayout>
        <Head title="Novo Produto" />

        <div class="space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Novo Produto</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Cadastre um novo produto no sistema
                </p>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit">
                <Card>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <Input
                            v-model="form.sku"
                            label="SKU"
                            placeholder="Ex: PROD-001"
                            :error="form.errors.sku"
                            required
                        />

                        <Input
                            v-model="form.name"
                            label="Nome"
                            placeholder="Nome do produto"
                            :error="form.errors.name"
                            required
                        />

                        <Select
                            v-model="form.category_id"
                            label="Categoria"
                            :options="categories"
                            placeholder="Selecione uma categoria"
                            :error="form.errors.category_id"
                            class="md:col-span-2"
                        />

                        <Input
                            v-model="form.unit"
                            label="Unidade"
                            placeholder="Ex: un, kg, lt, m"
                            :error="form.errors.unit"
                            required
                        />

                        <Input
                            v-model="form.selling_price"
                            type="number"
                            step="0.01"
                            min="0"
                            label="Preço de Venda"
                            placeholder="0,00"
                            :error="form.errors.selling_price"
                            required
                        />

                        <Input
                            v-model="form.current_quantity"
                            type="number"
                            min="0"
                            label="Quantidade Inicial"
                            placeholder="0"
                            :error="form.errors.current_quantity"
                        />

                        <Input
                            v-model="form.minimum_stock"
                            type="number"
                            min="0"
                            label="Estoque Mínimo"
                            placeholder="0"
                            :error="form.errors.minimum_stock"
                            help="Alerta quando estoque estiver abaixo deste valor"
                        />

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Descrição
                            </label>
                            <textarea
                                v-model="form.description"
                                rows="4"
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                placeholder="Descrição do produto..."
                            ></textarea>
                            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                        </div>
                    </div>

                    <template #footer>
                        <div class="flex justify-end space-x-3">
                            <Button type="button" variant="secondary" href="/products">
                                Cancelar
                            </Button>
                            <Button type="submit" variant="primary" :loading="form.processing">
                                Salvar Produto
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
import Select from '@/Components/Select.vue';
import Button from '@/Components/Button.vue';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    sku: '',
    name: '',
    category_id: '',
    description: '',
    unit: 'un',
    selling_price: '',
    current_quantity: '0',
    minimum_stock: '0',
});

const submit = () => {
    form.post('/products', {
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>
