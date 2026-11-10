<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { Mail, Loader2, ArrowRight, ArrowLeft, CheckCircle2 } from 'lucide-vue-next'

defineProps<{
    status?: string;
}>()

const form = useForm({
    email: '',
})

const submit = () => {
    form.post(route('password.email'))
}
</script>

<template>
    <AuthLayout
        title="Forgot Password?"
        description="No worries! Enter your email address and we'll send you a password reset link."
    >
        <Head title="Forgot Password – PawJoy" />

        <div
            v-if="status"
            class="mb-5 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center gap-3"
        >
            <CheckCircle2 class="w-5 h-5 text-green-600 shrink-0" />
            <span>{{ status }}</span>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                    Email Address <span class="text-[#c8566b]">*</span>
                </label>
                <div class="relative">
                    <Mail class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="yourname@example.com"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.email }"
                    />
                </div>
                <p v-if="form.errors.email" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                    <span>⚠️</span> {{ form.errors.email }}
                </p>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full flex items-center justify-center gap-2 bg-[#c8566b] hover:bg-[#b04860] active:scale-[0.99] disabled:bg-gray-200 disabled:text-gray-400 text-white font-semibold py-3.5 rounded-full shadow-lg shadow-rose-200/70 hover:shadow-xl hover:shadow-rose-300/80 transition-all duration-200 text-sm cursor-pointer disabled:cursor-not-allowed"
            >
                <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                <span>{{ form.processing ? 'Sending link...' : 'Email Password Reset Link' }}</span>
                <ArrowRight v-if="!form.processing" class="w-4 h-4" />
            </button>

            <div class="pt-4 border-t border-gray-100 text-center">
                <Link
                    :href="route('login')"
                    class="text-xs font-semibold text-[#c8566b] hover:text-[#b04860] hover:underline inline-flex items-center gap-1.5"
                >
                    <ArrowLeft class="w-3.5 h-3.5" />
                    <span>Return to log in</span>
                </Link>
            </div>
        </form>
    </AuthLayout>
</template>
