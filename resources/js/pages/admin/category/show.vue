<script lang="ts" setup>
import { computed } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Layers, FolderTree, Package } from 'lucide-vue-next';

export interface Category {
    id: number;
    name: string;
    slug: string;
    description?: string;
    parent_id?: number;
    parent?: Category | null;
    children: Category[];
    is_active: boolean;
    sort_order: number;
    meta_title?: string;
    meta_description?: string;
}

export interface Product {
    id: number;
    name: string;
    brand?: { id: number; name: string };
    images?: { id: number; image_path?: string; url?: string }[];
}

const props = defineProps<{
    category: Category;
    products: {
        data: Product[];
        links: any[];
    };
}>();

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Categories', href: '/admin/category' },
    { title: props.category.name, href: '' },
];
</script>

<template>
    <Head :title="`Category: ${category.name}`" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-5xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Top Header -->
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.category.index')"
                        class="p-2 rounded-xl border border-rose-200/70 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors shadow-sm"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                                {{ category.name }}
                            </h1>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                                :class="category.is_active
                                    ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60'
                                    : 'bg-gray-100 dark:bg-neutral-800 text-gray-500 border-gray-200 dark:border-neutral-700'"
                            >
                                {{ category.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <p class="text-xs font-mono text-gray-400 dark:text-neutral-500 mt-0.5">
                            Path: /{{ category.slug }} · Sort order: {{ category.sort_order }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                        Category Details
                    </h2>
                    <p class="text-sm text-gray-700 dark:text-neutral-300">
                        {{ category.description || 'No description provided.' }}
                    </p>
                    <div class="pt-2 text-xs text-gray-500 dark:text-neutral-400 space-y-1">
                        <div><strong>Parent:</strong> {{ category.parent?.name || 'None (Root Level)' }}</div>
                        <div v-if="category.meta_title"><strong>Meta Title:</strong> {{ category.meta_title }}</div>
                    </div>
                </div>

                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                        Sub-categories
                    </h2>
                    <div v-if="category.children && category.children.length" class="flex flex-wrap gap-2">
                        <span
                            v-for="child in category.children"
                            :key="child.id"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-rose-50 dark:bg-neutral-800 text-[#c8566b] dark:text-rose-300 border border-rose-100 dark:border-neutral-700"
                        >
                            <FolderTree class="w-3.5 h-3.5" />
                            {{ child.name }}
                        </span>
                    </div>
                    <p v-else class="text-xs text-gray-400">No sub-categories belong to this category.</p>
                </div>
            </div>

            <!-- Products in this category -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400 pb-2 border-b border-rose-100/50 dark:border-neutral-800">
                    Products in this Category ({{ products.data.length }})
                </h2>

                <div v-if="products.data.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div
                        v-for="prod in products.data"
                        :key="prod.id"
                        class="p-4 rounded-xl border border-rose-100 dark:border-neutral-800 bg-white dark:bg-neutral-800/40 hover:border-[#c8566b]/40 transition-all flex items-center gap-3"
                    >
                        <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-neutral-800 flex items-center justify-center shrink-0">
                            <Package class="w-5 h-5 text-[#c8566b] dark:text-rose-400" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-gray-800 dark:text-neutral-200 truncate">{{ prod.name }}</p>
                            <p class="text-[11px] text-gray-400 truncate">{{ prod.brand?.name || 'Unbranded' }}</p>
                        </div>
                    </div>
                </div>
                <p v-else class="text-xs text-gray-400 text-center py-6">No products assigned to this category yet.</p>
            </div>

        </div>
    </AdminLayout>
</template>
