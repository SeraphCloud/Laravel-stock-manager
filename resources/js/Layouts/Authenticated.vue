<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Top Navigation -->
        <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center">
                        <Link href="/dashboard" class="text-xl font-bold text-gray-800 dark:text-white">
                            Stock Manager
                        </Link>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center space-x-4">
                        <!-- Theme Toggle -->
                        <button
                            @click="toggleTheme"
                            class="p-2 rounded-md text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors"
                            title="Alternar tema"
                        >
                            <SunIcon v-if="isDark" class="w-5 h-5" />
                            <MoonIcon v-else class="w-5 h-5" />
                        </button>

                        <!-- User Menu -->
                        <div ref="userMenuRef" class="relative">
                            <button
                                @click="showUserMenu = !showUserMenu"
                                class="flex items-center space-x-2 text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                            >
                                <span>{{ $page.props.auth.user?.name || 'Usuário' }}</span>
                                <ChevronDownIcon class="w-4 h-4" />
                            </button>

                            <!-- Dropdown -->
                            <div
                                v-if="showUserMenu"
                                class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg border border-gray-200 dark:border-gray-700 z-50"
                            >
                                <div class="py-1">
                                    <Link
                                        href="/auth/logout"
                                        method="post"
                                        as="button"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700"
                                    >
                                        Sair
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="flex">
            <!-- Sidebar -->
            <aside class="w-64 min-h-screen bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 hidden md:block">
                <nav class="mt-5 px-4 space-y-1">
                    <NavLink href="/dashboard" :active="$page.url === '/dashboard'">
                        <HomeIcon class="w-5 h-5 mr-3" />
                        Dashboard
                    </NavLink>

                    <NavLink href="/products" :active="$page.url.startsWith('/products')">
                        <CubeIcon class="w-5 h-5 mr-3" />
                        Produtos
                    </NavLink>

                    <NavLink href="/categories" :active="$page.url.startsWith('/categories')">
                        <TagIcon class="w-5 h-5 mr-3" />
                        Categorias
                    </NavLink>

                    <NavLink href="/suppliers" :active="$page.url.startsWith('/suppliers')">
                        <TruckIcon class="w-5 h-5 mr-3" />
                        Fornecedores
                    </NavLink>

                    <NavLink href="/customers" :active="$page.url.startsWith('/customers')">
                        <UsersIcon class="w-5 h-5 mr-3" />
                        Clientes
                    </NavLink>

                    <NavLink href="/purchase-orders" :active="$page.url.startsWith('/purchase-orders')">
                        <ShoppingCartIcon class="w-5 h-5 mr-3" />
                        Compras
                    </NavLink>

                    <NavLink href="/sale-orders" :active="$page.url.startsWith('/sale-orders')">
                        <CurrencyDollarIcon class="w-5 h-5 mr-3" />
                        Vendas
                    </NavLink>

                    <NavLink href="/production-orders" :active="$page.url.startsWith('/production-orders')">
                        <CogIcon class="w-5 h-5 mr-3" />
                        Produção
                    </NavLink>

                    <NavLink href="/stock-movements" :active="$page.url.startsWith('/stock-movements')">
                        <ArrowsRightLeftIcon class="w-5 h-5 mr-3" />
                        Movimentações
                    </NavLink>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6 overflow-auto">
                <FlashMessages />
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import {
    HomeIcon, CubeIcon, TagIcon, TruckIcon, UsersIcon,
    ShoppingCartIcon, CurrencyDollarIcon, CogIcon,
    ArrowsRightLeftIcon, SunIcon, MoonIcon, ChevronDownIcon
} from '@heroicons/vue/24/outline';
import NavLink from '@/Components/NavLink.vue';
import FlashMessages from '@/Components/FlashMessages.vue';

const isDark = ref(false);
const showUserMenu = ref(false);
const userMenuRef = ref(null);

const toggleTheme = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    }
};

const closeUserMenu = (e) => {
    if (userMenuRef.value && !userMenuRef.value.contains(e.target)) {
        showUserMenu.value = false;
    }
};

onMounted(() => {
    // Check saved preference or system preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    }

    // Close user menu when clicking outside
    document.addEventListener('click', closeUserMenu);
});

onUnmounted(() => {
    document.removeEventListener('click', closeUserMenu);
});
</script>
