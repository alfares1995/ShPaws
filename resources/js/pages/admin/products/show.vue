<script lang="ts" setup>
import { computed } from 'vue'
import { Link, Head, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    ArrowLeft,
    Edit3,
    Package,
    Tag,
    Layers,
    DollarSign,
    CheckCircle2,
    XCircle,
    Star,
    ExternalLink
} from 'lucide-vue-next'

interface Product {
    id: number;
    name: string;
    sku: string;
    slug: string;
    short_description: string;
    description: string;
    price: number;
    compare_price?: number;
    cost_price?: number;
    stock_quantity: number;
    stock_status: string;
    track_stock: boolean;
    weight?: number;
    dimensions?: string;
    brand?: { name: string };
    categories: Array<{ id: number; name: string }>;
    is_featured: boolean;
    is_active: boolean;
    is_digital: boolean;
    images: Array<{ id: number; image_path: string; alt_text: string; is_primary: boolean }>;
    attribute_values: Array<{ id: number; attribute: { name: string }; value: string }>;
    reviews?: Array<{ id: number; user: { name: string }; comment: string; rating?: number; created_at?: string }>;
}

const page = usePage()
const product = computed<Product>(() => page.props.product as Product)

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Products', href: '/admin/product' },
    { title: product.value?.name || 'Product Details', href: '' },
]

const getImageUrl = (path: string) => {
    if (!path) return ''
    return path.startsWith('http') ? path : `/storage/${path}`
}
</script>

<template>
    <Head :title="`Product: ${product.name}`" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-5xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.product.index')"
                        class="p-2 rounded-xl border border-rose-200/70 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors shadow-sm"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                                {{ product.name }}
                            </h1>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                                :class="product.is_active
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60'
                                    : 'bg-gray-100 dark:bg-neutral-800 text-gray-500 border-gray-200 dark:border-neutral-700'"
                            >
                                {{ product.is_active ? 'Active' : 'Draft / Inactive' }}
                            </span>
                        </div>
                        <p class="text-xs font-mono text-gray-400 dark:text-neutral-500 mt-0.5">
                            SKU: {{ product.sku || 'N/A' }} · Slug: /{{ product.slug }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <Link
                        :href="route('admin.product.edit', { id: product.id })"
                        class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-rose-200 dark:shadow-none active:scale-95"
                    >
                        <Edit3 class="w-4 h-4" />
                        <span>Edit Product</span>
                    </Link>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Left 2 Cols: Gallery + Descriptions -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Photos Gallery Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                            Product Images
                        </h2>

                        <div v-if="product.images && product.images.length > 0" class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <div
                                v-for="img in product.images"
                                :key="img.id"
                                class="relative rounded-xl overflow-hidden border border-rose-100 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-800 aspect-square group"
                            >
                                <img :src="getImageUrl(img.image_path)" :alt="img.alt_text || product.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                                <span v-if="img.is_primary" class="absolute top-2 left-2 bg-[#c8566b] text-white text-[9px] font-bold px-2 py-0.5 rounded shadow">
                                    Primary
                                </span>
                            </div>
                        </div>
                        <div v-else class="text-center py-10 text-gray-400 dark:text-neutral-500 text-xs">
                            No product photos uploaded.
                        </div>
                    </div>

                    <!-- Description Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                            Description & Details
                        </h2>

                        <div v-if="product.short_description" class="p-3 bg-rose-50/40 dark:bg-neutral-800/40 rounded-xl border border-rose-100/60 dark:border-neutral-700 text-xs text-gray-700 dark:text-neutral-300 italic">
                            "{{ product.short_description }}"
                        </div>

                        <div class="text-sm text-gray-700 dark:text-neutral-300 leading-relaxed whitespace-pre-wrap">
                            {{ product.description || 'No detailed description provided.' }}
                        </div>
                    </div>

                    <!-- Customer Reviews Card -->
                    <div v-if="product.reviews && product.reviews.length > 0" class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                            Customer Reviews ({{ product.reviews.length }})
                        </h2>

                        <div class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <div v-for="rev in product.reviews" :key="rev.id" class="py-3">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-xs text-gray-900 dark:text-white">{{ rev.user?.name || 'Customer' }}</span>
                                    <div class="flex items-center text-amber-400">
                                        <Star v-for="i in (rev.rating || 5)" :key="i" class="w-3.5 h-3.5 fill-current" />
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600 dark:text-neutral-400">{{ rev.comment }}</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right 1 Col: Specs & Info -->
                <div class="space-y-6">

                    <!-- Pricing & Inventory Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                            Price & Inventory
                        </h3>

                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-gray-500 dark:text-neutral-400">Regular Price:</span>
                            <span class="text-xl font-extrabold text-[#c8566b] dark:text-rose-400">£{{ Number(product.price).toFixed(2) }}</span>
                        </div>

                        <div v-if="product.compare_price" class="flex items-center justify-between text-xs text-gray-500">
                            <span>Compare At:</span>
                            <span class="line-through">£{{ Number(product.compare_price).toFixed(2) }}</span>
                        </div>

                        <div v-if="product.cost_price" class="flex items-center justify-between text-xs text-gray-500">
                            <span>Cost Price:</span>
                            <span>£{{ Number(product.cost_price).toFixed(2) }}</span>
                        </div>

                        <div class="pt-3 border-t border-gray-100 dark:border-neutral-800 flex items-center justify-between text-xs">
                            <span class="text-gray-500 dark:text-neutral-400">Stock Quantity:</span>
                            <span class="font-bold text-gray-800 dark:text-neutral-200">{{ product.stock_quantity }} units</span>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500 dark:text-neutral-400">Stock Status:</span>
                            <span class="capitalize font-semibold text-gray-800 dark:text-neutral-200">{{ product.stock_status }}</span>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500 dark:text-neutral-400">Inventory Tracking:</span>
                            <span>{{ product.track_stock ? 'Enabled' : 'Disabled' }}</span>
                        </div>
                    </div>

                    <!-- Category & Brand Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                            Organization
                        </h3>

                        <div>
                            <span class="text-xs text-gray-500 dark:text-neutral-400 block mb-1">Categories:</span>
                            <div class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="cat in product.categories"
                                    :key="cat.id"
                                    class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 dark:bg-neutral-800 text-[#c8566b] dark:text-rose-300 border border-rose-100 dark:border-neutral-700"
                                >
                                    {{ cat.name }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-2">
                            <span class="text-xs text-gray-500 dark:text-neutral-400 block mb-1">Brand:</span>
                            <span class="text-xs font-semibold text-gray-800 dark:text-neutral-200">
                                {{ product.brand?.name || 'Unbranded' }}
                            </span>
                        </div>
                    </div>

                    <!-- Badges -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 dark:text-neutral-400">Featured on Home:</span>
                            <span :class="product.is_featured ? 'text-emerald-600 font-bold' : 'text-gray-400'">{{ product.is_featured ? 'Yes' : 'No' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-500 dark:text-neutral-400">Digital Product:</span>
                            <span :class="product.is_digital ? 'text-purple-600 font-bold' : 'text-gray-400'">{{ product.is_digital ? 'Yes' : 'No' }}</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </AdminLayout>
</template>