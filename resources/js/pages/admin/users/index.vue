<script setup lang="ts">
import { ref, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    Users,
    Plus,
    Search,
    X,
    ShieldCheck,
    UserCheck,
    UserX,
    Clock
} from 'lucide-vue-next'

interface UserItem {
    id: number;
    name: string;
    email: string;
    role: string;
    status?: string;
    created_at?: string;
}

const props = defineProps<{
    users: {
        data: UserItem[];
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
        role?: string;
        status?: string;
    };
}>()

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Users', href: '/admin/users' },
]

const filters = ref({
    search: props.filters.search || '',
    role: props.filters.role || '',
    status: props.filters.status || '',
})

let searchTimeout: ReturnType<typeof setTimeout>

const applyFilters = () => {
    router.get(route('admin.users.index'), filters.value, {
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

const resetFilters = () => {
    filters.value = {
        search: '',
        role: '',
        status: '',
    }
    applyFilters()
}

const getStatusBadge = (status?: string) => {
    const s = status?.toLowerCase() || 'active'
    if (s === 'active') {
        return 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60'
    }
    if (s === 'suspended') {
        return 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-800/60'
    }
    return 'bg-gray-100 dark:bg-neutral-800 text-gray-500 border-gray-200 dark:border-neutral-700'
}

const formatDate = (dateString?: string) => {
    if (!dateString) return 'N/A'
    return new Date(dateString).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    })
}
</script>

<template>
    <Head title="Users Management" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-7xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                        User Accounts
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                        Manage customers, administrators, and store permissions.
                    </p>
                </div>
                <div>
                    <Link
                        :href="route('admin.users.create')"
                        class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-rose-200 dark:shadow-none active:scale-95"
                    >
                        <Plus class="w-4 h-4" />
                        <span>Add New User</span>
                    </Link>
                </div>
            </div>

            <!-- Toolbar & Filters -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm p-4 flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="relative w-full sm:max-w-md">
                    <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="filters.search"
                        @input="onSearchInput"
                        type="text"
                        placeholder="Search by name or email..."
                        class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                    />
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <select
                        v-model="filters.role"
                        @change="applyFilters"
                        class="px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Roles</option>
                        <option value="admin">Administrator</option>
                        <option value="user">Customer</option>
                    </select>

                    <select
                        v-model="filters.status"
                        @change="applyFilters"
                        class="px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>

                    <button
                        v-if="filters.search || filters.role || filters.status"
                        @click="resetFilters"
                        class="p-2 rounded-xl border border-gray-200 dark:border-neutral-700 text-gray-400 hover:text-gray-600 dark:hover:text-neutral-300"
                        title="Reset Filters"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <!-- Users Table Card -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50/80 dark:bg-neutral-800/60 text-[11px] font-bold text-gray-400 dark:text-neutral-400 uppercase tracking-wider border-b border-gray-100 dark:border-neutral-800">
                            <tr>
                                <th class="px-6 py-3.5">User</th>
                                <th class="px-4 py-3.5">Role</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5">Registered</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <tr v-if="users.data.length === 0">
                                <td colspan="4" class="px-6 py-16 text-center text-gray-400 dark:text-neutral-500">
                                    <Users class="w-12 h-12 mx-auto mb-3 opacity-30 text-[#c8566b]" />
                                    <p class="text-sm font-semibold">No users found</p>
                                </td>
                            </tr>
                            <tr
                                v-for="user in users.data"
                                :key="user.id"
                                class="hover:bg-rose-50/20 dark:hover:bg-neutral-800/30 transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-[#fdf1f3] dark:bg-neutral-800 border border-rose-100 dark:border-neutral-700 text-[#c8566b] dark:text-rose-300 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ user.name ? user.name.charAt(0).toUpperCase() : 'U' }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-xs text-gray-900 dark:text-white">{{ user.name }}</p>
                                            <p class="text-[11px] text-gray-400 dark:text-neutral-500">{{ user.email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                                        :class="user.role === 'admin'
                                            ? 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-800/60'
                                            : 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800/60'"
                                    >
                                        <ShieldCheck v-if="user.role === 'admin'" class="w-3.5 h-3.5" />
                                        <Users v-else class="w-3.5 h-3.5" />
                                        {{ user.role === 'admin' ? 'Administrator' : 'Customer' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border"
                                        :class="getStatusBadge(user.status)"
                                    >
                                        {{ user.status ? user.status.charAt(0).toUpperCase() + user.status.slice(1) : 'Active' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs text-gray-500 dark:text-neutral-400">
                                    {{ formatDate(user.created_at) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="users.last_page > 1"
                    class="px-6 py-4 border-t border-gray-100 dark:border-neutral-800 flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400"
                >
                    <p>Showing {{ users.from }} to {{ users.to }} of {{ users.total }} users</p>
                    <div class="flex items-center gap-1.5">
                        <Link
                            v-if="users.prev_page_url"
                            :href="users.prev_page_url"
                            class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Previous
                        </Link>
                        <span class="px-2 font-medium">Page {{ users.current_page }} of {{ users.last_page }}</span>
                        <Link
                            v-if="users.next_page_url"
                            :href="users.next_page_url"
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
