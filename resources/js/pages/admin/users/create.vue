<script lang="ts" setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import {
    User,
    Mail,
    Lock,
    Phone,
    Calendar,
    Shield,
    CheckCircle,
    ArrowLeft,
    UserPlus,
    Loader2
} from 'lucide-vue-next'

const breadcrumbs = [
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Users', href: '/admin/users' },
    { title: 'Create User', href: '/admin/users/create' },
]

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'user',
    phone: '',
    date_of_birth: '',
    gender: '',
    status: 'active',
})

const submit = () => {
    form.post(route('admin.users.store'), {
        preserveScroll: true,
    })
}
</script>

<template>
    <Head title="Create User" />
    <AdminLayout :breadcrumbs="breadcrumbs">
        <div class="p-6 max-w-4xl mx-auto space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <Link
                        :href="route('admin.users.index')"
                        class="p-2 rounded-xl border border-gray-200 dark:border-neutral-700 hover:bg-gray-100 dark:hover:bg-neutral-800 text-gray-500 dark:text-neutral-400 transition-colors"
                        title="Back to Users"
                    >
                        <ArrowLeft class="w-5 h-5" />
                    </Link>
                    <div>
                        <h1 class="text-2xl font-bold font-serif text-gray-900 dark:text-white">Create New User</h1>
                        <p class="text-sm text-gray-500 dark:text-neutral-400">Add a customer or administrator account to your PawJoy store</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <Link
                        :href="route('admin.users.index')"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-neutral-800 rounded-xl transition-colors"
                    >
                        Cancel
                    </Link>
                    <button
                        type="button"
                        @click="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-xl bg-[#c8566b] hover:bg-[#b04860] text-white text-sm font-semibold shadow-sm hover:shadow transition-all disabled:opacity-50"
                    >
                        <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                        <UserPlus v-else class="w-4 h-4" />
                        <span>{{ form.processing ? 'Creating...' : 'Create User' }}</span>
                    </button>
                </div>
            </div>

            <!-- Form Cards -->
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Account Info -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 p-6 shadow-sm space-y-5">
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100 dark:border-neutral-800">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 flex items-center justify-center text-[#c8566b]">
                            <User class="w-4 h-4" />
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Account Information</h2>
                            <p class="text-xs text-gray-500 dark:text-neutral-400">Basic identification and contact credentials</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Full Name -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Full Name <span class="text-[#c8566b]">*</span>
                            </label>
                            <div class="relative">
                                <User class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    placeholder="Jane Doe"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>
                            <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1">{{ form.errors.name }}</p>
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Email Address <span class="text-[#c8566b]">*</span>
                            </label>
                            <div class="relative">
                                <Mail class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input
                                    v-model="form.email"
                                    type="email"
                                    required
                                    placeholder="jane@example.com"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>
                            <p v-if="form.errors.email" class="text-xs text-rose-500 mt-1">{{ form.errors.email }}</p>
                        </div>

                        <!-- Role -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                System Role <span class="text-[#c8566b]">*</span>
                            </label>
                            <div class="relative">
                                <Shield class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <select
                                    v-model="form.role"
                                    required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                                >
                                    <option value="user">Customer (Store User)</option>
                                    <option value="admin">Administrator (Full Access)</option>
                                </select>
                            </div>
                            <p v-if="form.errors.role" class="text-xs text-rose-500 mt-1">{{ form.errors.role }}</p>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Account Status <span class="text-[#c8566b]">*</span>
                            </label>
                            <div class="relative">
                                <CheckCircle class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <select
                                    v-model="form.status"
                                    required
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                                >
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="suspended">Suspended</option>
                                </select>
                            </div>
                            <p v-if="form.errors.status" class="text-xs text-rose-500 mt-1">{{ form.errors.status }}</p>
                        </div>
                    </div>
                </div>

                <!-- Security / Password -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 p-6 shadow-sm space-y-5">
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100 dark:border-neutral-800">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 flex items-center justify-center text-[#c8566b]">
                            <Lock class="w-4 h-4" />
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Security & Password</h2>
                            <p class="text-xs text-gray-500 dark:text-neutral-400">Set a secure password for user authentication</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Password -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Password <span class="text-[#c8566b]">*</span>
                            </label>
                            <div class="relative">
                                <Lock class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input
                                    v-model="form.password"
                                    type="password"
                                    required
                                    placeholder="••••••••"
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>
                            <p v-if="form.errors.password" class="text-xs text-rose-500 mt-1">{{ form.errors.password }}</p>
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Confirm Password <span class="text-[#c8566b]">*</span>
                            </label>
                            <div class="relative">
                                <Lock class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input
                                    v-model="form.password_confirmation"
                                    type="password"
                                    required
                                    placeholder="••••••••"
                                    autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>
                            <p v-if="form.errors.password_confirmation" class="text-xs text-rose-500 mt-1">{{ form.errors.password_confirmation }}</p>
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 p-6 shadow-sm space-y-5">
                    <div class="flex items-center gap-2 pb-3 border-b border-gray-100 dark:border-neutral-800">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/50 flex items-center justify-center text-[#c8566b]">
                            <Calendar class="w-4 h-4" />
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Profile Details (Optional)</h2>
                            <p class="text-xs text-gray-500 dark:text-neutral-400">Additional details for customer profiles and orders</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Phone -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Phone Number
                            </label>
                            <div class="relative">
                                <Phone class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    placeholder="+1 (555) 000-0000"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>
                            <p v-if="form.errors.phone" class="text-xs text-rose-500 mt-1">{{ form.errors.phone }}</p>
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Date of Birth
                            </label>
                            <div class="relative">
                                <Calendar class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" />
                                <input
                                    v-model="form.date_of_birth"
                                    type="date"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
                                />
                            </div>
                            <p v-if="form.errors.date_of_birth" class="text-xs text-rose-500 mt-1">{{ form.errors.date_of_birth }}</p>
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-neutral-300 uppercase tracking-wider mb-1.5">
                                Gender
                            </label>
                            <select
                                v-model="form.gender"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all cursor-pointer"
                            >
                                <option value="">Not Specified</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <p v-if="form.errors.gender" class="text-xs text-rose-500 mt-1">{{ form.errors.gender }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action buttons -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <Link
                        :href="route('admin.users.index')"
                        class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-neutral-700 text-gray-700 dark:text-neutral-300 font-medium text-sm hover:bg-gray-100 dark:hover:bg-neutral-800 transition-colors"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#c8566b] hover:bg-[#b04860] text-white font-semibold text-sm shadow-md hover:shadow-lg hover:shadow-rose-500/20 active:scale-[0.99] transition-all disabled:opacity-50"
                    >
                        <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                        <UserPlus v-else class="w-4 h-4" />
                        <span>{{ form.processing ? 'Creating User...' : 'Create User' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>