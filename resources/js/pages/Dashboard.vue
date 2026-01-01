<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { AlertTriangle, DollarSign, Package, ShoppingCart, TrendingUp } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    description: string | null;
    price: string;
    stock_quantity: number;
    image: string | null;
}

interface OrderItem {
    id: number;
    product: Product;
    quantity: number;
    price: string;
}

interface Order {
    id: number;
    user: {
        name: string;
        email: string;
    };
    total: string;
    status: string;
    created_at: string;
    items: OrderItem[];
}

interface Props {
    todayRevenue: number;
    todayOrderCount: number;
    todaysOrders: Order[];
    lowStockProducts: Product[];
    outOfStockProducts: Product[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Stats Cards -->
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <!-- Today's Revenue -->
                <div class="relative overflow-hidden rounded-xl border border-sidebar-border/70 bg-white p-6 dark:border-sidebar-border dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                Today's Revenue
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                ${{ todayRevenue.toFixed(2) }}
                            </p>
                        </div>
                        <div class="rounded-full bg-green-100 p-3 dark:bg-green-900">
                            <DollarSign class="h-6 w-6 text-green-600 dark:text-green-400" />
                        </div>
                    </div>
                </div>

                <!-- Today's Orders -->
                <div class="relative overflow-hidden rounded-xl border border-sidebar-border/70 bg-white p-6 dark:border-sidebar-border dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                Today's Orders
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ todayOrderCount }}
                            </p>
                        </div>
                        <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900">
                            <ShoppingCart class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                <div class="relative overflow-hidden rounded-xl border border-sidebar-border/70 bg-white p-6 dark:border-sidebar-border dark:bg-gray-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                Low Stock Items
                            </p>
                            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                                {{ lowStockProducts.length }}
                            </p>
                        </div>
                        <div class="rounded-full bg-yellow-100 p-3 dark:bg-yellow-900">
                            <AlertTriangle class="h-6 w-6 text-yellow-600 dark:text-yellow-400" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid gap-4 lg:grid-cols-2">
                <!-- Today's Sales Report -->
                <div class="relative rounded-xl border border-sidebar-border/70 bg-white p-6 dark:border-sidebar-border dark:bg-gray-800">
                    <div class="mb-4 flex items-center gap-2">
                        <TrendingUp class="h-5 w-5 text-gray-600 dark:text-gray-400" />
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Today's Sales Report
                        </h2>
                    </div>

                    <div v-if="todaysOrders.length > 0" class="space-y-3">
                        <div
                            v-for="order in todaysOrders"
                            :key="order.id"
                            class="rounded-lg border border-gray-200 p-4 dark:border-gray-700"
                        >
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        Order #{{ order.id }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ order.user.name }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900 dark:text-white">
                                        ${{ parseFloat(order.total).toFixed(2) }}
                                    </p>
                                    <span class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200">
                                        {{ order.status }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-3 space-y-1">
                                <p class="text-xs font-medium text-gray-600 dark:text-gray-400">
                                    Items:
                                </p>
                                <div
                                    v-for="item in order.items"
                                    :key="item.id"
                                    class="text-sm text-gray-700 dark:text-gray-300"
                                >
                                    {{ item.product.name }} × {{ item.quantity }} - ${{ parseFloat(item.price).toFixed(2) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-8 text-center">
                        <ShoppingCart class="mx-auto mb-3 h-12 w-12 text-gray-400 dark:text-gray-500" />
                        <p class="text-gray-600 dark:text-gray-400">
                            No orders today yet
                        </p>
                    </div>
                </div>

                <!-- Low Stock Notifications -->
                <div class="relative rounded-xl border border-sidebar-border/70 bg-white p-6 dark:border-sidebar-border dark:bg-gray-800">
                    <div class="mb-4 flex items-center gap-2">
                        <Package class="h-5 w-5 text-gray-600 dark:text-gray-400" />
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                            Low Stock Notifications
                        </h2>
                    </div>

                    <div v-if="lowStockProducts.length > 0 || outOfStockProducts.length > 0" class="space-y-3">
                        <!-- Out of Stock Products -->
                        <div
                            v-for="product in outOfStockProducts"
                            :key="'out-' + product.id"
                            class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950"
                        >
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ product.name }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        ${{ parseFloat(product.price).toFixed(2) }}
                                    </p>
                                </div>
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800 dark:bg-red-900 dark:text-red-200">
                                    OUT OF STOCK
                                </span>
                            </div>
                        </div>

                        <!-- Low Stock Products -->
                        <div
                            v-for="product in lowStockProducts"
                            :key="'low-' + product.id"
                            class="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-900 dark:bg-yellow-950"
                        >
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ product.name }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        ${{ parseFloat(product.price).toFixed(2) }}
                                    </p>
                                </div>
                                <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    {{ product.stock_quantity }} left
                                </span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-8 text-center">
                        <Package class="mx-auto mb-3 h-12 w-12 text-gray-400 dark:text-gray-500" />
                        <p class="text-gray-600 dark:text-gray-400">
                            All products are well stocked
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
