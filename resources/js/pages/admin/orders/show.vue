<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { Link, router, Head } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    ArrowLeft,
    ShoppingBag,
    CreditCard,
    MapPin,
    User,
    Package,
    Clock,
    Truck,
    CheckCircle2,
    XCircle,
    RotateCcw,
    X,
    ExternalLink
} from 'lucide-vue-next'

const props = defineProps<{
    order: any;
}>()

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Orders', href: '/admin/orders' },
    { title: `#${props.order.order_number}`, href: '' },
]

const statusLoading = ref(false)
const statusForm = reactive({
    status: props.order.status || 'pending',
})

const successMessage = ref<string | null>(null)

const showRefundModal = ref(false)
const refundLoading = ref(false)
const refundForm = reactive({
    amount: props.order.total_amount,
    reason: '',
})
const refundError = ref('')

const updateStatus = () => {
    statusLoading.value = true
    router.patch(
        route('admin.orders.update', props.order.id),
        { status: statusForm.status },
        {
            preserveState: true,
            onSuccess: () => {
                successMessage.value = 'Order status updated successfully'
                setTimeout(() => { successMessage.value = null }, 4000)
            },
            onFinish: () => {
                statusLoading.value = false
            },
        }
    )
}

const submitRefund = () => {
    refundError.value = ''
    if (!refundForm.amount || refundForm.amount <= 0) {
        refundError.value = 'Please enter a valid refund amount.'
        return
    }
    refundLoading.value = true
    router.post(
        route('admin.orders.refund', props.order.id),
        refundForm,
        {
            preserveState: true,
            onSuccess: () => {
                showRefundModal.value = false
                successMessage.value = 'Refund processed successfully'
                setTimeout(() => { successMessage.value = null }, 4000)
            },
            onError: (errors: any) => {
                refundError.value = errors.refund || errors.amount || 'Refund failed'
            },
            onFinish: () => {
                refundLoading.value = false
            },
        }
    )
}

const getStatusBadge = (s: string) => {
    switch (s?.toLowerCase()) {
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
    if (!dateString) return 'N/A'
    return new Date(dateString).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}

const getImageUrl = (path: string) => {
    if (!path) return ''
    return path.startsWith('http') ? path : `/storage/${path}`
}
</script>

<template>
    <Head :title="`Order #${order.order_number}`" />

    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 md:p-8 space-y-6 max-w-5xl mx-auto w-full bg-[#fdf7f8]/50 dark:bg-neutral-950/40 min-h-screen">

            <!-- Top Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.orders.index')"
                        class="p-2 rounded-xl border border-rose-200/70 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 transition-colors shadow-sm"
                    >
                        <ArrowLeft class="w-4 h-4" />
                    </Link>
                    <div>
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white" style="font-family:'Playfair Display',serif;">
                                Order #{{ order.order_number }}
                            </h1>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border"
                                :class="getStatusBadge(order.status).bg"
                            >
                                <component :is="getStatusBadge(order.status).icon" class="w-3.5 h-3.5" />
                                {{ getStatusBadge(order.status).label }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 dark:text-neutral-500 mt-0.5">
                            Placed on {{ formatDate(order.created_at) }}
                        </p>
                    </div>
                </div>

                <!-- Status Update and Refund Bar -->
                <div class="flex items-center gap-2 flex-wrap">
                    <select
                        v-model="statusForm.status"
                        class="px-3 py-2 text-xs font-medium rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-gray-800 dark:text-neutral-200 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b]"
                    >
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="refunded">Refunded</option>
                    </select>

                    <button
                        @click="updateStatus"
                        :disabled="statusLoading || statusForm.status === order.status"
                        class="bg-[#c8566b] hover:bg-[#b04860] disabled:bg-gray-300 dark:disabled:bg-neutral-800 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm"
                    >
                        {{ statusLoading ? 'Updating...' : 'Update Status' }}
                    </button>

                    <button
                        v-if="order.status !== 'refunded' && order.status !== 'cancelled'"
                        @click="showRefundModal = true"
                        class="inline-flex items-center gap-1 px-3 py-2 rounded-xl border border-rose-200 dark:border-rose-900/60 text-rose-600 dark:text-rose-400 text-xs font-semibold hover:bg-rose-50 dark:hover:bg-neutral-800 transition-colors"
                    >
                        <RotateCcw class="w-3.5 h-3.5" />
                        <span>Refund</span>
                    </button>
                </div>
            </div>

            <!-- Toast alert -->
            <div
                v-if="successMessage"
                class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-300 text-xs font-semibold flex items-center gap-2"
            >
                <CheckCircle2 class="w-4 h-4 shrink-0" />
                <span>{{ successMessage }}</span>
            </div>

            <!-- Main Layout Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Left 2 Cols: Order Items -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Line items card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-rose-100/50 dark:border-neutral-800 flex items-center justify-between bg-[#fdf7f8]/50 dark:bg-neutral-900/50">
                            <h2 class="font-bold text-xs uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                                Purchased Items ({{ order.items ? order.items.length : 0 }})
                            </h2>
                        </div>

                        <div class="divide-y divide-gray-100 dark:divide-neutral-800">
                            <div
                                v-for="item in order.items"
                                :key="item.id"
                                class="p-6 flex items-center gap-4"
                            >
                                <div class="w-14 h-14 rounded-xl bg-[#fdf1f3] dark:bg-neutral-800 border border-rose-100 dark:border-neutral-700 overflow-hidden shrink-0 flex items-center justify-center">
                                    <img
                                        v-if="item.product?.images && item.product.images.length"
                                        :src="getImageUrl(item.product.images[0].image_path)"
                                        :alt="item.product_name"
                                        class="w-full h-full object-cover"
                                    />
                                    <Package v-else class="w-6 h-6 text-[#c8566b]" />
                                </div>

                                <div class="min-w-0 flex-1">
                                    <h3 class="font-bold text-xs text-gray-900 dark:text-white">
                                        {{ item.product_name || item.product?.name }}
                                    </h3>
                                    <p class="text-[11px] text-gray-400 dark:text-neutral-500 font-mono mt-0.5">
                                        SKU: {{ item.sku || item.product?.sku || 'N/A' }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-neutral-400 mt-1">
                                        £{{ Number(item.unit_price).toFixed(2) }} × {{ item.quantity }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <span class="font-extrabold text-sm text-[#c8566b] dark:text-rose-400">
                                        £{{ Number(item.total_price || (item.unit_price * item.quantity)).toFixed(2) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Totals Breakdown -->
                        <div class="p-6 bg-gray-50/60 dark:bg-neutral-800/40 border-t border-gray-100 dark:border-neutral-800 space-y-2 text-xs">
                            <div class="flex justify-between text-gray-500 dark:text-neutral-400">
                                <span>Subtotal</span>
                                <span>£{{ Number(order.subtotal || order.total_amount).toFixed(2) }}</span>
                            </div>
                            <div v-if="order.tax_amount" class="flex justify-between text-gray-500 dark:text-neutral-400">
                                <span>Tax</span>
                                <span>£{{ Number(order.tax_amount).toFixed(2) }}</span>
                            </div>
                            <div v-if="order.shipping_cost" class="flex justify-between text-gray-500 dark:text-neutral-400">
                                <span>Shipping</span>
                                <span>£{{ Number(order.shipping_cost).toFixed(2) }}</span>
                            </div>
                            <div v-if="order.discount_amount" class="flex justify-between text-emerald-600 font-semibold">
                                <span>Discount</span>
                                <span>-£{{ Number(order.discount_amount).toFixed(2) }}</span>
                            </div>
                            <div class="pt-3 border-t border-gray-200 dark:border-neutral-700 flex justify-between font-bold text-sm text-gray-900 dark:text-white">
                                <span>Total Paid</span>
                                <span class="text-[#c8566b] dark:text-rose-400 text-base">
                                    £{{ Number(order.total_amount).toFixed(2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right 1 Col: Customer & Shipping -->
                <div class="space-y-6">

                    <!-- Customer Info Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 pb-2 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <User class="w-4 h-4" />
                            <span>Customer</span>
                        </div>

                        <div>
                            <p class="font-bold text-xs text-gray-900 dark:text-white">
                                {{ order.user ? order.user.name : 'Guest Customer' }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-neutral-400 mt-0.5">
                                {{ order.user ? order.user.email : order.guest_email }}
                            </p>
                            <p v-if="order.user" class="text-[10px] text-gray-400 mt-1">
                                Customer Account ID #{{ order.user.id }}
                            </p>
                        </div>
                    </div>

                    <!-- Shipping Address Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 pb-2 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <MapPin class="w-4 h-4" />
                            <span>Shipping Address</span>
                        </div>

                        <div v-if="order.addresses && order.addresses.length > 0" class="text-xs text-gray-700 dark:text-neutral-300 space-y-1">
                            <p class="font-semibold">{{ order.addresses[0].first_name }} {{ order.addresses[0].last_name }}</p>
                            <p>{{ order.addresses[0].address_line1 }}</p>
                            <p v-if="order.addresses[0].address_line2">{{ order.addresses[0].address_line2 }}</p>
                            <p>{{ order.addresses[0].city }}, {{ order.addresses[0].postal_code }}</p>
                            <p class="text-gray-400">{{ order.addresses[0].country_code || 'United Kingdom' }}</p>
                        </div>
                        <div v-else class="text-xs text-gray-400">
                            Standard delivery address on file.
                        </div>
                    </div>

                    <!-- Payment Information Card -->
                    <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-rose-100 dark:border-neutral-800 p-6 shadow-sm space-y-3">
                        <div class="flex items-center gap-2 pb-2 border-b border-rose-100/50 dark:border-neutral-800 text-xs font-bold uppercase tracking-wider text-[#c8566b] dark:text-rose-400">
                            <CreditCard class="w-4 h-4" />
                            <span>Payment Status</span>
                        </div>

                        <div v-if="order.payments && order.payments.length" class="space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-neutral-400">Method:</span>
                                <span class="font-bold uppercase">{{ order.payments[0].payment_method }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 dark:text-neutral-400">Status:</span>
                                <span class="capitalize font-semibold text-emerald-600">{{ order.payments[0].status }}</span>
                            </div>
                        </div>
                        <div v-else class="text-xs text-gray-400">
                            Payment confirmation processed.
                        </div>
                    </div>

                </div>

            </div>

            <!-- Refund Modal -->
            <div
                v-if="showRefundModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm"
            >
                <div class="bg-white dark:bg-neutral-900 rounded-3xl border border-rose-100 dark:border-neutral-800 max-w-md w-full p-6 shadow-2xl space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-rose-100/50 dark:border-neutral-800">
                        <h3 class="font-bold text-gray-900 dark:text-white text-base">Issue Refund</h3>
                        <button @click="showRefundModal = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-neutral-200">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div v-if="refundError" class="p-3 rounded-xl bg-rose-50 text-rose-700 text-xs font-medium">
                        {{ refundError }}
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1">
                                Refund Amount (£)
                            </label>
                            <input
                                v-model="refundForm.amount"
                                type="number"
                                step="0.01"
                                :max="order.total_amount"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm"
                            />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wide mb-1">
                                Reason
                            </label>
                            <textarea
                                v-model="refundForm.reason"
                                rows="2"
                                placeholder="Customer return, damaged package, etc..."
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm resize-none"
                            ></textarea>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-2 border-t border-gray-100 dark:border-neutral-800">
                        <button
                            @click="showRefundModal = false"
                            class="px-4 py-2 rounded-xl border border-gray-200 dark:border-neutral-700 text-xs font-semibold text-gray-600 dark:text-neutral-400"
                        >
                            Cancel
                        </button>
                        <button
                            @click="submitRefund"
                            :disabled="refundLoading"
                            class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition-all"
                        >
                            {{ refundLoading ? 'Processing...' : 'Confirm Refund' }}
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </AdminLayout>
</template>