<script lang="ts" setup>
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { ArrowLeft, Tag, Globe, ExternalLink, Package } from 'lucide-vue-next'

interface Brand {
    id: number;
    name: string;
    slug?: string;
    description?: string;
    logo?: string;
    website?: string;
    is_active: boolean;
    products_count?: number;
}

interface Product {
    id: number;
    name: string;
    price: number;
    images?: Array<{ id: number; image_path: string }>;
    categories?: Array<{ id: number; name: string }>;
}

const props = defineProps<{
    brand: Brand;
    products: {
        data: Product[];
        links: any[];
    };
}>()

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Brands', href: '/admin/brands' },
    { title: props.brand.name, href: '' },
]

const getImageUrl = (path: string) => {
    if (!path) return ''
    return path.startsWith('http') ? path : `/storage/${path}`
}
</script>

<template>
    <Head :title="`Brand: ${brand.name}`" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-5xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Top Header -->
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.brands.index')"
                        class="p-2 rounded-xl border border-rose-200/70 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors shadow-sm"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                                {{ brand.name }}
                            </h1>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                                :class="brand.is_active
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60'
                                    : 'bg-gray-100 dark:bg-neutral-800 text-gray-500 border-gray-200 dark:border-neutral-700'"
                            >
                                {{ brand.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">
                            {{ brand.products_count ?? products.data.length }} products associated
                        </p>
                    </div>
                </div>
            </div>

            <!-- Brand Info Card -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm flex flex-col sm:flex-row gap-6 items-start">
                <div class="w-20 h-20 rounded-2xl bg-gray-50 dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 p-2 flex items-center justify-center shrink-0">
                    <img
                        v-if="brand.logo"
                        :src="`/storage/${brand.logo}`"
                        :alt="brand.name"
                        class="w-full h-full object-contain"
                    />
                    <Tag v-else class="w-8 h-8 text-[#c8566b]" />
                </div>

                <div class="space-y-2 flex-1">
                    <p class="text-sm text-gray-700 dark:text-neutral-300 leading-relaxed">
                        {{ brand.description || 'No description provided for this brand.' }}
                    </p>

                    <div v-if="brand.website" class="pt-2">
                        <a
                            :href="brand.website"
                            target="_blank"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#c8566b] dark:text-rose-400 hover:underline"
                        >
                            <Globe class="w-4 h-4" />
                            <span>{{ brand.website }}</span>
                            <ExternalLink class="w-3 h-3 opacity-60" />
                        </a>
                    </div>
                </div>
            </div>

            <!-- Brand Products Grid -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                    Catalog Items by {{ brand.name }} ({{ products.data.length }})
                </h2>

                <div v-if="products.data.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <Link
                        v-for="prod in products.data"
                        :key="prod.id"
                        :href="route('admin.product.show', { id: prod.id })"
                        class="p-4 rounded-xl border border-rose-100 dark:border-neutral-800 bg-white dark:bg-neutral-800/40 hover:border-[#c8566b]/40 transition-all flex items-center gap-3 group"
                    >
                        <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-neutral-800 border border-rose-100 dark:border-neutral-700 flex items-center justify-center shrink-0 overflow-hidden">
                            <img
                                v-if="prod.images && prod.images.length"
                                :src="getImageUrl(prod.images[0].image_path)"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                            />
                            <Package v-else class="w-5 h-5 text-[#c8566b]" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-gray-800 dark:text-neutral-200 truncate group-hover:text-[#c8566b] transition-colors">
                                {{ prod.name }}
                            </p>
                            <p class="text-xs font-extrabold text-[#c8566b] dark:text-rose-400">
                                £{{ Number(prod.price).toFixed(2) }}
                            </p>
                        </div>
                    </Link>
                </div>
                <p v-else class="text-xs text-gray-400 text-center py-8">
                    No products assigned to this brand yet.
                </p>
            </div>

        </div>
    </AdminLayout>
</template>