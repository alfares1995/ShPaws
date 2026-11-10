<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    ShoppingBag,
    Search,
    X,
    Eye,
    Clock,
    Package,
    Truck,
    CheckCircle2,
    XCircle,
    CreditCard,
    ChevronLeft,
    ChevronRight
} from 'lucide-vue-next'

interface Order {
    id: number;
    order_number: string;
    total_amount: number;
    currency: string;
    status: string;
    created_at: string;
    user?: { id: number; name: string; email: string };
    guest_email?: string;
    payments?: Array<{ id: number; payment_method: string; status: string }>;
}

const props = defineProps<{
    orders: {
        data: Order[];
        current_page: number;
        last_page: number;
        total: number;
        from: number;
        to: number;
        prev_page_url?: string;
        next_page_url?: string;
    };
}>()

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Orders', href: '/admin/orders' },
]

// Current URL query params
const params = new URLSearchParams(window.location.search)
const search = ref(params.get('search') || '')
const status = ref(params.get('status') || '')

let searchTimeout: ReturnType<typeof setTimeout>

const applyFilters = () => {
    router.get(route('admin.orders.index'), {
        search: search.value || undefined,
        status: status.value || undefined,
    }, {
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
    search.value = ''
    status.value = ''
    applyFilters()
}

const getStatusBadge = (s: string) => {
    switch (s.toLowerCase()) {
        case 'pending':
            return { bg: 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-800/60', icon: Clock, label: 'Pending' };
        case 'processing':
            return { bg: 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-800/60', icon: Package, label: 'Processing' };
        case 'shipped':
            return { bg: 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-400 border-indigo-200 dark:border-indigo-800/60', icon: Truck, label: 'Shipped' };
        case 'delivered':
            return { bg: 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60', icon: CheckCircle2, label: 'Delivered' };
        case 'cancelled':
        case 'refunded':
            return { bg: 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-800/60', icon: XCircle, label: s };
        default:
            return { bg: 'bg-gray-50 dark:bg-neutral-800 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-neutral-700', icon: Clock, label: s };
    }
}

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}
</script>

<template>
    <Head title="Orders Management" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-7xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                        Orders Management
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                        Track customer orders, manage shipping fulfillment, and process refunds.
                    </p>
                </div>
            </div>

            <!-- Toolbar & Filters -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm p-4 flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="relative w-full sm:max-w-md">
                    <Search class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
                    <input
                        v-model="search"
                        @input="onSearchInput"
                        type="text"
                        placeholder="Search order #, customer name, email..."
                        class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                    />
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                    <select
                        v-model="status"
                        @change="applyFilters"
                        class="px-3 py-2 text-xs rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50/50 dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                    >
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="refunded">Refunded</option>
                    </select>

                    <button
                        v-if="search || status"
                        @click="resetFilters"
                        class="p-2 rounded-xl border border-gray-200 dark:border-neutral-700 text-gray-400 hover:text-gray-600 dark:hover:text-neutral-300"
                        title="Reset Filters"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <!-- Orders Table Card -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50/80 dark:bg-neutral-800/60 text-[11px] font-bold text-gray-400 dark:text-neutral-400 uppercase tracking-wider border-b border-gray-100 dark:border-neutral-800">
                            <tr>
                                <th class="px-6 py-3.5">Order #</th>
                                <th class="px-4 py-3.5">Customer</th>
                                <th class="px-4 py-3.5">Payment</th>
                                <th class="px-4 py-3.5">Fulfillment</th>
                                <th class="px-4 py-3.5 text-right">Total</th>
                                <th class="px-6 py-3.5 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <tr v-if="orders.data.length === 0">
                                <td colspan="6" class="px-6 py-16 text-center text-gray-400 dark:text-neutral-500">
                                    <ShoppingBag class="w-12 h-12 mx-auto mb-3 opacity-30 text-[#c8566b]" />
                                    <p class="text-sm font-semibold">No orders found</p>
                                </td>
                            </tr>
                            <tr
                                v-for="order in orders.data"
                                :key="order.id"
                                class="hover:bg-rose-50/20 dark:hover:bg-neutral-800/30 transition-colors"
                            >
                                <td class="px-6 py-4">
                                    <span class="font-mono font-bold text-xs text-gray-900 dark:text-white">
                                        #{{ order.order_number }}
                                    </span>
                                    <span class="block text-[11px] text-gray-400 dark:text-neutral-500 font-sans">
                                        {{ formatDate(order.created_at) }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <p class="font-bold text-gray-800 dark:text-neutral-200">
                                        {{ order.user ? order.user.name : (order.guest_email ? order.guest_email.split('@')[0] : 'Guest') }}
                                    </p>
                                    <p class="text-gray-400 dark:text-neutral-500 text-[11px]">
                                        {{ order.user ? order.user.email : order.guest_email }}
                                    </p>
                                </td>
                                <td class="px-4 py-4 text-xs">
                                    <span
                                        v-if="order.payments && order.payments.length > 0"
                                        class="inline-flex items-center gap-1 font-semibold uppercase text-[10px] px-2 py-0.5 rounded bg-gray-100 dark:bg-neutral-800 text-gray-600 dark:text-neutral-300"
                                    >
                                        <CreditCard class="w-3 h-3" />
                                        {{ order.payments[0].payment_method }}
                                    </span>
                                    <span v-else class="text-gray-400 text-xs">Pending</span>
                                </td>
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border"
                                        :class="getStatusBadge(order.status).bg"
                                    >
                                        <component :is="getStatusBadge(order.status).icon" class="w-3 h-3" />
                                        {{ getStatusBadge(order.status).label }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right font-extrabold text-sm text-[#c8566b] dark:text-rose-400">
                                    £{{ Number(order.total_amount).toFixed(2) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link
                                        :href="route('admin.orders.show', { id: order.id })"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-rose-200 dark:border-neutral-700 text-xs font-semibold text-[#c8566b] dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-neutral-800 transition-colors"
                                    >
                                        <Eye class="w-3.5 h-3.5" />
                                        <span>Details</span>
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    v-if="orders.last_page > 1"
                    class="px-6 py-4 border-t border-gray-100 dark:border-neutral-800 flex items-center justify-between text-xs text-gray-500 dark:text-neutral-400"
                >
                    <p>Showing {{ orders.from }} to {{ orders.to }} of {{ orders.total }} orders</p>
                    <div class="flex items-center gap-1.5">
                        <Link
                            v-if="orders.prev_page_url"
                            :href="orders.prev_page_url"
                            class="px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors"
                        >
                            Previous
                        </Link>
                        <span class="px-2 font-medium">Page {{ orders.current_page }} of {{ orders.last_page }}</span>
                        <Link
                            v-if="orders.next_page_url"
                            :href="orders.next_page_url"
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