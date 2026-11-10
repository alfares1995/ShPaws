<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    TrendingUp,
    ShoppingBag,
    Package,
    Users,
    MessageSquare,
    AlertTriangle,
    ArrowUpRight,
    PlusCircle,
    CheckCircle2,
    Clock,
    Truck,
    XCircle,
    Store
} from 'lucide-vue-next';

interface Stats {
    revenue: number;
    totalOrders: number;
    pendingOrders: number;
    processingOrders: number;
    shippedOrders: number;
    deliveredOrders: number;
    totalProducts: number;
    activeProducts: number;
    lowStockProducts: number;
    totalCustomers: number;
    openTickets: number;
    totalTickets: number;
}

interface Order {
    id: number;
    order_number: string;
    total_amount: number;
    status: string;
    currency: string;
    created_at: string;
    user?: { id: number; name: string; email: string };
    guest_email?: string;
}

interface Ticket {
    id: number;
    name: string;
    email: string;
    subject: string;
    status: string;
    created_at: string;
}

interface LowStockProduct {
    id: number;
    name: string;
    sku: string;
    stock_quantity: number;
    min_stock_level: number;
    price: number;
}

defineProps<{
    stats: Stats;
    recentOrders: Order[];
    recentTickets: Ticket[];
    lowStockList: LowStockProduct[];
}>();

const breadcrumbs = [
    {
        title: 'Admin Dashboard',
        href: '/admin/dashboard',
    },
];

const getStatusBadge = (status: string) => {
    switch (status.toLowerCase()) {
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
            return { bg: 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-800/60', icon: XCircle, label: status };
        default:
            return { bg: 'bg-gray-50 dark:bg-neutral-800 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-neutral-700', icon: Clock, label: status };
    }
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-8 max-w-7xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Welcome Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-bold tracking-widest uppercase text-[#c8566b] dark:text-rose-400">Overview</span>
                        <span class="inline-block w-1 h-1 rounded-full bg-rose-300"></span>
                        <span class="text-xs text-gray-400 dark:text-neutral-400">Store Performance</span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                        Store Dashboard 🐾
                    </h1>
                    <p class="text-sm text-gray-500 dark:text-neutral-400 mt-0.5">
                        Here is what is happening in your store today.
                    </p>
                </div>

                <!-- Quick Action Buttons -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <Link
                        :href="route('admin.product.create')"
                        class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-rose-200 dark:shadow-none"
                    >
                        <PlusCircle class="w-4 h-4" />
                        <span>Add Product</span>
                    </Link>
                    <Link
                        :href="route('admin.orders.index')"
                        class="inline-flex items-center gap-2 bg-white dark:bg-neutral-900 hover:bg-rose-50 dark:hover:bg-neutral-800 text-gray-700 dark:text-neutral-200 border border-rose-100 dark:border-neutral-800 text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm"
                    >
                        <ShoppingBag class="w-4 h-4 text-[#c8566b] dark:text-rose-400" />
                        <span>Orders ({{ stats.totalOrders }})</span>
                    </Link>
                    <Link
                        href="/admin/contacts"
                        class="inline-flex items-center gap-2 bg-white dark:bg-neutral-900 hover:bg-rose-50 dark:hover:bg-neutral-800 text-gray-700 dark:text-neutral-200 border border-rose-100 dark:border-neutral-800 text-xs font-semibold px-4 py-2.5 rounded-xl transition-all shadow-sm"
                    >
                        <MessageSquare class="w-4 h-4 text-[#c8566b] dark:text-rose-400" />
                        <span>Messages</span>
                        <span v-if="stats.openTickets > 0" class="w-2 h-2 rounded-full bg-rose-500"></span>
                    </Link>
                </div>
            </div>

            <!-- 4 Key Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <!-- Revenue Card -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm relative overflow-hidden group hover:border-[#c8566b]/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-neutral-400">Total Revenue</span>
                        <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-[#c8566b] dark:text-rose-400 flex items-center justify-center">
                            <TrendingUp class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1" style="font-family:'Playfair Display',serif;">
                        £{{ Number(stats.revenue).toFixed(2) }}
                    </div>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 flex items-center gap-1.5">
                        <span class="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-0.5">
                            <ArrowUpRight class="w-3.5 h-3.5" />
                            Active
                        </span>
                        <span>Across all non-cancelled orders</span>
                    </p>
                </div>

                <!-- Orders Card -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm relative overflow-hidden group hover:border-[#c8566b]/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-neutral-400">Total Orders</span>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                            <ShoppingBag class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1" style="font-family:'Playfair Display',serif;">
                        {{ stats.totalOrders }}
                    </div>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 flex items-center gap-2">
                        <span v-if="stats.pendingOrders > 0" class="inline-flex items-center gap-1 font-semibold text-amber-600 dark:text-amber-400">
                            {{ stats.pendingOrders }} pending
                        </span>
                        <span v-else class="text-gray-400">No pending orders</span>
                    </p>
                </div>

                <!-- Products Card -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm relative overflow-hidden group hover:border-[#c8566b]/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-neutral-400">Catalog Products</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                            <Package class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1" style="font-family:'Playfair Display',serif;">
                        {{ stats.totalProducts }}
                    </div>
                    <p class="text-xs text-gray-500 dark:text-neutral-400 flex items-center gap-2">
                        <span class="text-emerald-600 dark:text-emerald-400 font-semibold">{{ stats.activeProducts }} active</span>
                        <span v-if="stats.lowStockProducts > 0" class="text-rose-500 dark:text-rose-400 font-semibold">
                            · {{ stats.lowStockProducts }} low stock
                        </span>
                    </p>
                </div>

                <!-- Customers Card -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm relative overflow-hidden group hover:border-[#c8566b]/40 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-neutral-400">Customers</span>
                        <div class="w-10 h-10 rounded-xl bg-purple-50 dark:bg-purple-950/40 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                            <Users class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white mb-1" style="font-family:'Playfair Display',serif;">
                        {{ stats.totalCustomers }}
                    </div>
                    <p class="text-xs text-gray-500 dark:text-neutral-400">
                        Registered shopper accounts
                    </p>
                </div>

            </div>

            <!-- Main Content: Recent Orders (Left) + Sidebar Widgets (Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                <!-- Left 2 Cols: Recent Orders Table -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-rose-100/60 dark:border-neutral-800/80 flex items-center justify-between bg-[#fdf7f8]/60 dark:bg-neutral-900/60">
                            <div>
                                <h2 class="font-bold text-gray-800 dark:text-neutral-100 text-base">Recent Orders</h2>
                                <p class="text-xs text-gray-400 dark:text-neutral-400">Latest customer purchases</p>
                            </div>
                            <Link
                                :href="route('admin.orders.index')"
                                class="text-xs font-semibold text-[#c8566b] dark:text-rose-400 hover:underline flex items-center gap-1"
                            >
                                View All Orders
                                <ArrowUpRight class="w-3.5 h-3.5" />
                            </Link>
                        </div>

                        <!-- Orders List / Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50/70 dark:bg-neutral-800/50 text-[11px] font-bold text-gray-400 dark:text-neutral-400 uppercase tracking-wider border-b border-gray-100 dark:border-neutral-800">
                                    <tr>
                                        <th class="px-6 py-3">Order</th>
                                        <th class="px-4 py-3">Customer</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-right">Total</th>
                                        <th class="px-6 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
                                    <tr v-if="recentOrders.length === 0">
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 dark:text-neutral-500 text-sm">
                                            No orders placed yet.
                                        </td>
                                    </tr>
                                    <tr
                                        v-for="order in recentOrders"
                                        :key="order.id"
                                        class="hover:bg-rose-50/30 dark:hover:bg-neutral-800/40 transition-colors"
                                    >
                                        <td class="px-6 py-4 font-mono font-semibold text-xs text-gray-800 dark:text-neutral-200">
                                            #{{ order.order_number }}
                                            <span class="block font-sans font-normal text-[11px] text-gray-400 dark:text-neutral-500">
                                                {{ formatDate(order.created_at) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-xs">
                                            <p class="font-semibold text-gray-800 dark:text-neutral-200">
                                                {{ order.user ? order.user.name : (order.guest_email ? order.guest_email.split('@')[0] : 'Guest') }}
                                            </p>
                                            <p class="text-gray-400 dark:text-neutral-500 text-[11px] truncate max-w-[150px]">
                                                {{ order.user ? order.user.email : order.guest_email }}
                                            </p>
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
                                        <td class="px-4 py-4 text-right font-bold text-sm text-[#c8566b] dark:text-rose-400">
                                            £{{ Number(order.total_amount).toFixed(2) }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <Link
                                                :href="route('admin.orders.show', { id: order.id })"
                                                class="text-xs font-semibold text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-neutral-700 hover:border-[#c8566b]/40 transition-colors"
                                            >
                                                View
                                            </Link>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Low Stock Alerts Card (if any) -->
                    <div
                        v-if="lowStockList.length > 0"
                        class="bg-amber-50/80 dark:bg-amber-950/20 rounded-2xl border border-amber-200/80 dark:border-amber-900/50 p-5"
                    >
                        <div class="flex items-center gap-2 mb-3">
                            <AlertTriangle class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0" />
                            <h3 class="font-bold text-sm text-amber-900 dark:text-amber-300">Inventory Notice: Low Stock Items</h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div
                                v-for="item in lowStockList"
                                :key="item.id"
                                class="bg-white dark:bg-neutral-900 rounded-xl p-3 border border-amber-100 dark:border-neutral-800 flex items-center justify-between"
                            >
                                <div class="min-w-0 flex-1 pr-2">
                                    <p class="font-semibold text-xs text-gray-800 dark:text-neutral-200 truncate">{{ item.name }}</p>
                                    <p class="text-[11px] text-gray-400">SKU: {{ item.sku }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 shrink-0">
                                    {{ item.stock_quantity }} left
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Col: Messages & Quick Tools -->
                <div class="space-y-6">

                    <!-- Customer Inquiries Widget -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-rose-100/60 dark:border-neutral-800/80 flex items-center justify-between bg-[#fdf7f8]/60 dark:bg-neutral-900/60">
                            <div>
                                <h3 class="font-bold text-gray-800 dark:text-neutral-100 text-sm">Customer Messages</h3>
                                <p class="text-xs text-gray-400 dark:text-neutral-400">{{ stats.openTickets }} unanswered inquiries</p>
                            </div>
                            <Link
                                href="/admin/contacts"
                                class="text-xs font-semibold text-[#c8566b] dark:text-rose-400 hover:underline"
                            >
                                Inbox
                            </Link>
                        </div>

                        <div class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <div v-if="recentTickets.length === 0" class="p-6 text-center text-gray-400 text-xs">
                                No messages received yet.
                            </div>
                            <Link
                                v-for="ticket in recentTickets"
                                :key="ticket.id"
                                :href="`/admin/contacts/${ticket.id}`"
                                class="p-4 block hover:bg-rose-50/30 dark:hover:bg-neutral-800/40 transition-colors"
                            >
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="text-xs font-bold text-gray-800 dark:text-neutral-200 truncate">{{ ticket.name }}</span>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0"
                                        :class="ticket.status === 'open' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400'"
                                    >
                                        {{ ticket.status }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 dark:text-neutral-400 font-medium truncate">{{ ticket.subject }}</p>
                                <p class="text-[10px] text-gray-400 mt-1">{{ formatDate(ticket.created_at) }}</p>
                            </Link>
                        </div>
                    </div>

                    <!-- Store Quick Links -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm p-6 space-y-3">
                        <h3 class="font-bold text-sm text-gray-800 dark:text-neutral-100 mb-2">Quick Navigation</h3>

                        <a
                            href="/"
                            target="_blank"
                            class="flex items-center justify-between p-3 rounded-xl border border-gray-200 dark:border-neutral-700 hover:border-[#c8566b] text-xs font-semibold text-gray-700 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors"
                        >
                            <span class="flex items-center gap-2">
                                <Store class="w-4 h-4 text-[#c8566b]" />
                                Customer Home Page
                            </span>
                            <ArrowUpRight class="w-3.5 h-3.5 text-gray-400" />
                        </a>

                        <a
                            href="/products"
                            target="_blank"
                            class="flex items-center justify-between p-3 rounded-xl border border-gray-200 dark:border-neutral-700 hover:border-[#c8566b] text-xs font-semibold text-gray-700 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors"
                        >
                            <span class="flex items-center gap-2">
                                <Package class="w-4 h-4 text-[#c8566b]" />
                                Customer Product Catalog
                            </span>
                            <ArrowUpRight class="w-3.5 h-3.5 text-gray-400" />
                        </a>

                        <Link
                            :href="route('admin.category.index')"
                            class="flex items-center justify-between p-3 rounded-xl border border-gray-200 dark:border-neutral-700 hover:border-[#c8566b] text-xs font-semibold text-gray-700 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors"
                        >
                            <span class="flex items-center gap-2">
                                <PlusCircle class="w-4 h-4 text-[#c8566b]" />
                                Manage Categories & Brands
                            </span>
                            <ArrowUpRight class="w-3.5 h-3.5 text-gray-400" />
                        </Link>
                    </div>

                </div>

            </div>

        </div>
    </AdminLayout>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600;700&display=swap');
</style>
