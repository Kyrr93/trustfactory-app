<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import cart from '@/routes/cart';
import { Head, router } from '@inertiajs/vue3';
import { ShoppingCart } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    description: string | null;
    price: string;
    stock_quantity: number;
    image: string | null;
}

interface Props {
    products: Product[];
}

const props = defineProps<Props>();

const addToCart = (productId: number) => {
    router.post(cart.add(productId).url, {
        quantity: 1,
    }, {
        preserveScroll: true,
    });
};

const isLowStock = (quantity: number) => quantity <= 10 && quantity > 0;
const isOutOfStock = (quantity: number) => quantity === 0;
</script>

<template>
    <Head title="Products" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-12 dark:bg-gray-900">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="mb-8 flex items-center justify-between">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Products</h1>
                    <a
                        :href="cart.index().url"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        <ShoppingCart class="h-5 w-5" />
                        View Cart
                    </a>
                </div>

                <div
                    class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
                >
                    <div
                        v-for="product in products"
                        :key="product.id"
                        class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-shadow hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div
                            class="flex h-48 items-center justify-center bg-gray-100 dark:bg-gray-700"
                        >
                            <img
                                v-if="product.image"
                                :src="product.image"
                                :alt="product.name"
                                class="h-full w-full object-cover"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center text-gray-400 dark:text-gray-500"
                            >
                                <svg
                                    class="h-16 w-16"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>
                            </div>
                        </div>

                        <div class="p-4">
                            <h3
                                class="mb-2 text-lg font-semibold text-gray-900 dark:text-white"
                            >
                                {{ product.name }}
                            </h3>

                            <p
                                v-if="product.description"
                                class="mb-4 line-clamp-2 text-sm text-gray-600 dark:text-gray-400"
                            >
                                {{ product.description }}
                            </p>

                            <div class="mb-4 flex items-center justify-between">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">
                                    ${{ product.price }}
                                </span>

                                <span
                                    v-if="isOutOfStock(product.stock_quantity)"
                                    class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-800"
                                >
                                    Out of Stock
                                </span>
                                <span
                                    v-else-if="
                                        isLowStock(product.stock_quantity)
                                    "
                                    class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800"
                                >
                                    Low Stock
                                </span>
                                <span
                                    v-else
                                    class="text-sm text-gray-600 dark:text-gray-400"
                                >
                                    {{ product.stock_quantity }} in stock
                                </span>
                            </div>

                            <button
                                @click="addToCart(product.id)"
                                :disabled="isOutOfStock(product.stock_quantity)"
                                class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-gray-300 disabled:text-gray-500"
                            >
                                <span
                                    v-if="isOutOfStock(product.stock_quantity)"
                                >
                                    Out of Stock
                                </span>
                                <span v-else>Add to Cart</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    v-if="products.length === 0"
                    class="rounded-lg border border-gray-200 bg-white p-12 text-center dark:border-gray-700 dark:bg-gray-800"
                >
                    <p class="text-gray-500 dark:text-gray-400">No products available.</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
