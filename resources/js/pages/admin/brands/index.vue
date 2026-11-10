<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    Tag,
    Plus,
    Search,
    Edit3,
    Trash2,
    Eye,
    Globe,
    X,
    ExternalLink
} from 'lucide-vue-next'
import CreateBrandModal from './create.vue'
import EditBrandModal from './edit.vue'

interface Brand {
    id: number;
    name: string;
    slug?: string;
    description?: string;
    logo?: string;
    website?: string;
    is_active: boolean;
    created_at?: string;
}

const props = defineProps<{
    brands: {
        data: Brand[];
        current_page: number;
        last_page: number;
        total: number;
        from: number;
        to: number;
        prev_page_url?: string;
        next_page_url?: string;
    };
    filters: {
        search?: string;
        is_active?: string | boolean;
    };
}>()

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Brands', href: '/admin/brands' },
]

const showCreateModal = ref(false)
const showEditModal = ref(false)
const editingBrand = ref<Brand | null>(null)

const filters = ref({
    search: props.filters.search || '',
    is_active: props.filters.is_active !== undefined ? props.filters.is_active : '',
})

let searchTimeout: ReturnType<typeof setTimeout>

const applyFilters = () => {
    router.get(route('admin.brands.index'), filters.value, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    })
}

const onSearchInput = () => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        applyFilters()
    }, 400)
}

const openEditModal = (brand: Brand) => {
    editingBrand.value = brand
    showEditModal.value = true
}

const handleDelete = (id: number, name: string) => {
    if (confirm(`Are you sure you want to delete brand "${name}"?`)) {
        router.delete(route('admin.brands.destroy', id), {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <Head title="Brands Management" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-7xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                        Toy Brands
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                        Manage manufacturers and partnered brands for your toys.
                    </p>
                </div>
                <div>
                    <button
                        @click="showCreateModal = true"
                        type="button"
                        class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-rose-200 dark:shadow-none active:scale-95"
                    >
                        <Plus class="w-4 h-4" />
                        <span>Add Brand</span>
                    </button>
                </div>
            </div>

            <!-- Toolbar & Filters -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm p-4 flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="flex items-center gap-3 w-full sm:w-auto flex-1 max-w-md">
                    <div class="relative w-full">
                        <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input
                            v-model="filters.search"
                            @input="onSearchInput"
                            type="text"
                            placeholder="Search brand name..."
                            class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                        />
                    </div>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <select
                        v-model="filters.is_active"
                        @change="applyFilters"
                        class="px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Statuses</option>
                        <option :value="1">Active</option>
                        <option :value="0">Inactive</option>
                    </select>

                    <button
                        v-if="filters.search || filters.is_active !== ''"
                        @click="filters.search = ''; filters.is_active = ''; applyFilters();"
                        class="p-2 rounded-xl border border-gray-200 dark:border-neutral-700 text-gray-400 hover:text-gray-600 dark:hover:text-neutral-300"
                        title="Reset Filters"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <!-- Brands Table Card -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50/80 dark:bg-neutral-800/60 text-[11px] font-bold text-gray-400 dark:text-neutral-400 uppercase tracking-wider border-b border-gray-100 dark:border-neutral-800">
                            <tr>
                                <th class="px-6 py-3.5">Brand</th>
                                <th class="px-4 py-3.5">Website</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-6 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <tr v-if="brands.data.length === 0">
                                <td colspan="4" class="px-6 py-16 text-center text-gray-400 dark:text-neutral-500">
                                    <Tag class="w-12 h-12 mx-auto mb-3 opacity-30 text-[#c8566b]" />
                                    <p class="text-sm font-semibold">No brands found</p>
                                </td>
                            </tr>
                            <tr
                                v-for="brand in brands.data"
                                :key="brand.id"
                                class="hover:bg-rose-50/20 dark:hover:bg-neutral-800/30 transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 flex items-center justify-center shrink-0 overflow-hidden">
                                            <img
                                                v-if="brand.logo"
                                                :src="`/storage/${brand.logo}`"
                                                :alt="brand.name"
                                                class="w-full h-full object-contain p-1"
                                            />
                                            <Tag v-else class="w-4 h-4 text-[#c8566b]" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-xs text-gray-900 dark:text-white">{{ brand.name }}</p>
                                            <p v-if="brand.description" class="text-[11px] text-gray-400 dark:text-neutral-500 line-clamp-1 mt-0.5">
                                                {{ brand.description }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <a
                                        v-if="brand.website"
                                        :href="brand.website"
                                        target="_blank"
                                        class="inline-flex items-center gap-1 text-[#c8566b] dark:text-rose-400 hover:underline"
                                    >
                                        <Globe class="w-3.5 h-3.5" />
                                        <span>{{ brand.website.replace(/^https?:\/\//, '') }}</span>
                                        <ExternalLink class="w-3 h-3 opacity-60" />
                                    </a>
                                    <span v-else class="text-gray-400 text-[11px]">N/A</span>
                                </td>
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border"
                                        :class="brand.is_active
                                            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60'
                                            : 'bg-gray-100 dark:bg-neutral-800 text-gray-500 border-gray-200 dark:border-neutral-700'"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full" :class="brand.is_active ? 'bg-emerald-500' : 'bg-gray-400'"></span>
                                        {{ brand.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <Link
                                            :href="route('admin.brands.show', brand.id)"
                                            class="p-1.5 rounded-lg text-gray-500 hover:text-[#c8566b] hover:bg-rose-50 dark:hover:bg-neutral-800 dark:text-neutral-400 transition-colors"
                                            title="View Details"
                                        >
                                            <Eye class="w-4 h-4" />
                                        </Link>
                                        <button
                                            @click="openEditModal(brand)"
                                            type="button"
                                            class="p-1.5 rounded-lg text-gray-500 hover:text-[#c8566b] hover:bg-rose-50 dark:hover:bg-neutral-800 dark:text-neutral-400 transition-colors"
                                            title="Edit Brand"
                                        >
                                            <Edit3 class="w-4 h-4" />
                                        </button>
                                        <button
                                            @click="handleDelete(brand.id, brand.name)"
                                            type="button"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-neutral-800 transition-colors"
                                            title="Delete Brand"
                                        >
                                            <Trash2 class="w-4 h-4" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="brands.last_page > 1"
                    class="px-6 py-4 border-t border-gray-100 dark:border-neutral-800 flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400"
                >
                    <p>Showing {{ brands.from }} to {{ brands.to }} of {{ brands.total }} brands</p>
                    <div class="flex items-center gap-1.5">
                        <Link
                            v-if="brands.prev_page_url"
                            :href="brands.prev_page_url"
                            class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Previous
                        </Link>
                        <span class="px-2 font-medium">Page {{ brands.current_page }} of {{ brands.last_page }}</span>
                        <Link
                            v-if="brands.next_page_url"
                            :href="brands.next_page_url"
                            class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Next
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Create Modal -->
            <div
                v-if="showCreateModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            >
                <div class="bg-white dark:bg-neutral-900 rounded-3xl border border-rose-100 dark:border-neutral-800 max-w-lg w-full p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-rose-100/50 dark:border-neutral-800">
                        <h3 class="font-bold text-gray-900 dark:text-white text-base">New Brand</h3>
                        <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-neutral-200">
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                    <CreateBrandModal @close="showCreateModal = false" />
                </div>
            </div>

            <!-- Edit Modal -->
            <div
                v-if="showEditModal && editingBrand"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            >
                <div class="bg-white dark:bg-neutral-900 rounded-3xl border border-rose-100 dark:border-neutral-800 max-w-lg w-full p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-rose-100/50 dark:border-neutral-800">
                        <h3 class="font-bold text-gray-900 dark:text-white text-base">Edit: {{ editingBrand.name }}</h3>
                        <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-neutral-200">
                            <X class="w-5 h-5" />
                        </button>
                    </div>
                    <EditBrandModal
                        :brand="editingBrand"
                        @close="showEditModal = false"
                    />
                </div>
            </div>

        </div>
    </AdminLayout>
</template>
