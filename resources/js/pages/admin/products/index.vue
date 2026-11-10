<script setup lang="ts">
import { ref, watch } from 'vue'
import { router, Link, Head } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue';
import {
    Package,
    Plus,
    Search,
    Edit3,
    Trash2,
    Eye,
    ExternalLink,
    Filter,
    X,
    ChevronLeft,
    ChevronRight,
    Tag
} from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    sku: string;
    price: number;
    compare_price?: number | null;
    stock_quantity: number;
    stock_status: string;
    is_active: boolean;
    brand?: { id: number; name: string };
    categories?: Array<{ id: number; name: string }>;
    images?: Array<{ id: number; image_path: string; alt_text?: string }>;
}

const props = defineProps<{
    products: {
        data: Product[];
        current_page: number;
        last_page: number;
        total: number;
        from: number;
        to: number;
        prev_page_url?: string;
        next_page_url?: string;
    };
    categories: Array<{ id: number; name: string }>;
    brands: Array<{ id: number; name: string }>;
    filters: {
        search?: string;
        category_id?: string | number;
        brand_id?: string | number;
        stock_status?: string;
        is_active?: string | boolean;
    };
}>();

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Products', href: '/admin/product' },
];

const filters = ref({
    search: props.filters.search || '',
    category_id: props.filters.category_id || '',
    brand_id: props.filters.brand_id || '',
    stock_status: props.filters.stock_status || '',
    is_active: props.filters.is_active !== undefined ? props.filters.is_active : '',
});

let searchTimeout: ReturnType<typeof setTimeout>;

const applyFilters = () => {
    router.get(route('admin.product.index'), filters.value, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const onSearchInput = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 400);
};

const resetFilters = () => {
    filters.value = {
        search: '',
        category_id: '',
        brand_id: '',
        stock_status: '',
        is_active: '',
    };
    applyFilters();
};

const getImageUrl = (path: string) => {
    if (!path) return '';
    return path.startsWith('http') ? path : `/storage/${path}`;
};

const handleDelete = (id: number, name: string) => {
    if (confirm(`Are you sure you want to delete "${name}"? This cannot be undone.`)) {
        router.delete(route('admin.product.destroy', { id }), {
            preserveScroll: true,
        });
    }
};

const getStockBadge = (quantity: number, status: string) => {
    if (status === 'out_of_stock' || quantity <= 0) {
        return { label: 'Out of Stock', class: 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border-rose-200 dark:border-rose-800/60' };
    }
    if (status === 'on_backorder') {
        return { label: 'Backorder', class: 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border-amber-200 dark:border-amber-800/60' };
    }
    if (quantity <= 5) {
        return { label: `${quantity} Low Stock`, class: 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border-amber-200 dark:border-amber-800/60' };
    }
    return { label: `${quantity} In Stock`, class: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60' };
};
</script>

<template>
    <Head title="Products Management" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-7xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                        Product Catalog
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                        Manage your products, inventory, pricing and catalog visibility.
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.product.create')"
                        class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-rose-200 dark:shadow-none active:scale-95"
                    >
                        <Plus class="w-4 h-4" />
                        <span>Add New Product</span>
                    </Link>
                </div>
            </div>

            <!-- Filters & Search Toolbar -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm p-4 space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">

                    <!-- Search Input -->
                    <div class="relative lg:col-span-1">
                        <Search class="w-4 h-4 text-gray-400 dark:text-neutral-500 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="filters.search"
                            @input="onSearchInput"
                            type="text"
                            placeholder="Search name or SKU..."
                            class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                        />
                    </div>

                    <!-- Category Filter -->
                    <select
                        v-model="filters.category_id"
                        @change="applyFilters"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Categories</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>

                    <!-- Brand Filter -->
                    <select
                        v-model="filters.brand_id"
                        @change="applyFilters"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Brands</option>
                        <option v-for="brand in brands" :key="brand.id" :value="brand.id">
                            {{ brand.name }}
                        </option>
                    </select>

                    <!-- Stock Filter -->
                    <select
                        v-model="filters.stock_status"
                        @change="applyFilters"
                        class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Stock</option>
                        <option value="in_stock">In Stock</option>
                        <option value="out_of_stock">Out of Stock</option>
                        <option value="on_backorder">On Backorder</option>
                    </select>

                    <!-- Status Filter -->
                    <div class="flex items-center gap-2">
                        <select
                            v-model="filters.is_active"
                            @change="applyFilters"
                            class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                        >
                            <option value="">All Statuses</option>
                            <option :value="1">Active</option>
                            <option :value="0">Inactive</option>
                        </select>

                        <button
                            v-if="filters.search || filters.category_id || filters.brand_id || filters.stock_status || filters.is_active !== ''"
                            @click="resetFilters"
                            class="p-2 rounded-xl border border-gray-200 dark:border-neutral-700 hover:bg-gray-100 dark:hover:bg-neutral-800 text-gray-400 hover:text-gray-600 dark:hover:text-neutral-300 transition-colors"
                            title="Reset Filters"
                        >
                            <X class="w-4 h-4" />
                        </button>
                    </div>

                </div>
            </div>

            <!-- Products Table Card -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50/80 dark:bg-neutral-800/60 text-[11px] font-bold text-gray-400 dark:text-neutral-400 uppercase tracking-wider border-b border-gray-100 dark:border-neutral-800">
                            <tr>
                                <th class="px-6 py-3.5">Product</th>
                                <th class="px-4 py-3.5">Category & Brand</th>
                                <th class="px-4 py-3.5">Price</th>
                                <th class="px-4 py-3.5">Inventory</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <tr v-if="products.data.length === 0">
                                <td colspan="6" class="px-6 py-16 text-center text-gray-400 dark:text-neutral-500">
                                    <Package class="w-12 h-12 mx-auto mb-3 opacity-30 text-[#c8566b]" />
                                    <p class="text-sm font-semibold">No products found</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Try adjusting your filters or create a new product.</p>
                                </td>
                            </tr>
                            <tr
                                v-for="product in products.data"
                                :key="product.id"
                                class="hover:bg-rose-50/20 dark:hover:bg-neutral-800/30 transition-colors group"
                            >
                                <!-- Product Image & Name -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-[#fdf1f3] dark:bg-neutral-800 border border-rose-100 dark:border-neutral-700 flex items-center justify-center shrink-0 overflow-hidden">
                                            <img
                                                v-if="product.images && product.images.length > 0"
                                                :src="getImageUrl(product.images[0].image_path)"
                                                :alt="product.name"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                                            />
                                            <span v-else class="text-xl">🐾</span>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <Link
                                                :href="route('admin.product.show', { id: product.id })"
                                                class="font-semibold text-xs text-gray-900 dark:text-white hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors line-clamp-1"
                                            >
                                                {{ product.name }}
                                            </Link>
                                            <p class="text-[11px] font-mono text-gray-400 dark:text-neutral-500">
                                                SKU: {{ product.sku || 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Category & Brand -->
                                <td class="px-4 py-4 text-xs">
                                    <div class="flex flex-wrap gap-1 mb-1">
                                        <span
                                            v-for="cat in product.categories"
                                            :key="cat.id"
                                            class="inline-block px-2 py-0.5 rounded-full text-[10px] font-medium bg-rose-50 dark:bg-neutral-800 text-[#c8566b] dark:text-rose-300 border border-rose-100/60 dark:border-neutral-700"
                                        >
                                            {{ cat.name }}
                                        </span>
                                    </div>
                                    <span v-if="product.brand" class="text-[11px] text-gray-500 dark:text-neutral-400">
                                        {{ product.brand.name }}
                                    </span>
                                </td>

                                <!-- Price -->
                                <td class="px-4 py-4 text-xs">
                                    <span class="font-bold text-gray-900 dark:text-white text-sm">
                                        £{{ Number(product.price).toFixed(2) }}
                                    </span>
                                    <span
                                        v-if="product.compare_price && Number(product.compare_price) > Number(product.price)"
                                        class="block text-[11px] text-gray-400 line-through"
                                    >
                                        £{{ Number(product.compare_price).toFixed(2) }}
                                    </span>
                                </td>

                                <!-- Inventory / Stock -->
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border"
                                        :class="getStockBadge(product.stock_quantity, product.stock_status).class"
                                    >
                                        {{ getStockBadge(product.stock_quantity, product.stock_status).label }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border"
                                        :class="product.is_active
                                            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60'
                                            : 'bg-gray-100 dark:bg-neutral-800 text-gray-500 dark:text-neutral-400 border-gray-200 dark:border-neutral-700'"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full" :class="product.is_active ? 'bg-emerald-500' : 'bg-gray-400'"></span>
                                        {{ product.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <Link
                                            :href="route('admin.product.show', { id: product.id })"
                                            class="p-1.5 rounded-lg text-gray-500 hover:text-[#c8566b] hover:bg-rose-50 dark:hover:bg-neutral-800 dark:text-neutral-400 transition-colors"
                                            title="View Details"
                                        >
                                            <Eye class="w-4 h-4" />
                                        </Link>
                                        <Link
                                            :href="route('admin.product.edit', { id: product.id })"
                                            class="p-1.5 rounded-lg text-gray-500 hover:text-[#c8566b] hover:bg-rose-50 dark:hover:bg-neutral-800 dark:text-neutral-400 transition-colors"
                                            title="Edit Product"
                                        >
                                            <Edit3 class="w-4 h-4" />
                                        </Link>
                                        <button
                                            @click="handleDelete(product.id, product.name)"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-neutral-800 transition-colors"
                                            title="Delete Product"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination footer -->
                <div
                    v-if="products.last_page > 1"
                    class="px-6 py-4 border-t border-gray-100 dark:border-neutral-800 flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400"
                >
                    <p>Showing {{ products.from || 0 }} to {{ products.to || 0 }} of {{ products.total }} products</p>
                    <div class="flex items-center gap-1.5">
                        <Link
                            v-if="products.prev_page_url"
                            :href="products.prev_page_url"
                            class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Previous
                        </Link>
                        <span class="px-2 font-medium">Page {{ products.current_page }} of {{ products.last_page }}</span>
                        <Link
                            v-if="products.next_page_url"
                            :href="products.next_page_url"
                            class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Next
                        </Link>
                    </div>
                </div>
            </div>

        </div>
    </AdminLayout>
</template>
