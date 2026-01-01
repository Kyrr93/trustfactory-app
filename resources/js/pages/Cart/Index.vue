<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import cart from '@/routes/cart';
import products from '@/routes/products';
import { Head, router } from '@inertiajs/vue3';
import { Minus, Plus, ShoppingBag, Trash2 } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    description: string | null;
    price: string;
    stock_quantity: number;
    image: string | null;
}

interface CartItem {
    id: number;
    quantity: number;
    product: Product;
}

interface Props {
    cartItems: CartItem[];
    total: number;
}

const props = defineProps<Props>();

const updateQuantity = (cartItemId: number, newQuantity: number) => {
    if (newQuantity < 1) return;

    router.patch(cart.update(cartItemId).url, {
        quantity: newQuantity,
    }, {
        preserveScroll: true,
    });
};

const removeItem = (cartItemId: number) => {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        router.delete(cart.remove(cartItemId).url, {
            preserveScroll: true,
        });
    }
};

const getItemTotal = (item: CartItem) => {
    return (parseFloat(item.product.price) * item.quantity).toFixed(2);
};

const checkout = () => {
    if (confirm('Are you sure you want to place this order?')) {
        router.post(cart.checkout().url, {}, {
            preserveScroll: false,
        });
    }
};
</script>

<template>
    <Head title="Shopping Cart" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 py-12 dark:bg-gray-900">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="mb-8 flex items-center justify-between">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                        Shopping Cart
                    </h1>
                    <a
                        :href="products.index().url"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        <ShoppingBag class="h-5 w-5" />
                        Continue Shopping
                    </a>
                </div>

                <div v-if="cartItems.length > 0" class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <div class="space-y-4">
                            <div
                                v-for="item in cartItems"
                                :key="item.id"
                                class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                            >
                                <div class="flex gap-4 p-4">
                                    <div
                                        class="flex h-24 w-24 flex-shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700"
                                    >
                                        <img
                                            v-if="item.product.image"
                                            :src="item.product.image"
                                            :alt="item.product.name"
                                            class="h-full w-full object-cover"
                                        />
                                        <div
                                            v-else
                                            class="flex h-full w-full items-center justify-center text-gray-400 dark:text-gray-500"
                                        >
                                            <svg
                                                class="h-10 w-10"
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

                                    <div class="flex flex-1 flex-col justify-between">
                                        <div>
                                            <div class="flex items-start justify-between">
                                                <div>
                                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                                        {{ item.product.name }}
                                                    </h3>
                                                    <p
                                                        v-if="item.product.description"
                                                        class="mt-1 line-clamp-1 text-sm text-gray-600 dark:text-gray-400"
                                                    >
                                                        {{ item.product.description }}
                                                    </p>
                                                </div>
                                                <button
                                                    @click="removeItem(item.id)"
                                                    class="text-gray-400 transition-colors hover:text-red-600"
                                                    title="Remove item"
                                                >
                                                    <Trash2 class="h-5 w-5" />
                                                </button>
                                            </div>

                                            <div class="mt-2 flex items-center gap-2">
                                                <span class="text-sm text-gray-600 dark:text-gray-400">
                                                    Stock:
                                                    {{ item.product.stock_quantity }}
                                                </span>
                                                <span
                                                    v-if="item.product.stock_quantity <= 10"
                                                    class="rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-800"
                                                >
                                                    Low Stock
                                                </span>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <button
                                                    @click="updateQuantity(item.id, item.quantity - 1)"
                                                    :disabled="item.quantity <= 1"
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-300 text-gray-600 transition-colors hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                                                >
                                                    <Minus class="h-4 w-4" />
                                                </button>

                                                <span class="w-12 text-center font-medium dark:text-white">
                                                    {{ item.quantity }}
                                                </span>

                                                <button
                                                    @click="updateQuantity(item.id, item.quantity + 1)"
                                                    :disabled="item.quantity >= item.product.stock_quantity"
                                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-300 text-gray-600 transition-colors hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50"
                                                >
                                                    <Plus class="h-4 w-4" />
                                                </button>
                                            </div>

                                            <div class="text-right">
                                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                                    ${{ item.product.price }} each
                                                </div>
                                                <div class="text-lg font-bold text-gray-900 dark:text-white">
                                                    ${{ getItemTotal(item) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="sticky top-4 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">
                                Order Summary
                            </h2>

                            <div class="space-y-3">
                                <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                    <span>Subtotal</span>
                                    <span>${{ total.toFixed(2) }}</span>
                                </div>

                                <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                    <span>Shipping</span>
                                    <span class="text-green-600 dark:text-green-400">Free</span>
                                </div>

                                <div class="border-t border-gray-200 pt-3 dark:border-gray-700">
                                    <div class="flex justify-between text-lg font-bold text-gray-900 dark:text-white">
                                        <span>Total</span>
                                        <span>${{ total.toFixed(2) }}</span>
                                    </div>
                                </div>
                            </div>

                            <button
                                @click="checkout"
                                class="mt-6 w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                            >
                                Proceed to Checkout
                            </button>

                            <p class="mt-4 text-center text-xs text-gray-500 dark:text-gray-400">
                                Taxes calculated at checkout
                            </p>
                        </div>
                    </div>
                </div>

                <div
                    v-else
                    class="rounded-lg border border-gray-200 bg-white p-12 text-center shadow-sm dark:border-gray-700 dark:bg-gray-800"
                >
                    <ShoppingBag class="mx-auto mb-4 h-16 w-16 text-gray-400 dark:text-gray-500" />
                    <h3 class="mb-2 text-xl font-semibold text-gray-900 dark:text-white">
                        Your cart is empty
                    </h3>
                    <p class="mb-6 text-gray-600 dark:text-gray-400">
                        Add some products to get started!
                    </p>
                    <a
                        :href="products.index().url"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        <ShoppingBag class="h-5 w-5" />
                        Browse Products
                    </a>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
