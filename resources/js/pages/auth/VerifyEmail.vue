<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { MailCheck, Loader2, LogOut, ArrowRight, CheckCircle2 } from 'lucide-vue-next'

defineProps<{
    status?: string;
}>()

const form = useForm({})

const submit = () => {
    form.post(route('verification.send'))
}
</script>

<template>
    <AuthLayout
        title="Verify Your Email"
        description="Thanks for joining PawJoy! Before getting started, please check your inbox and verify your email address."
    >
        <Head title="Email Verification – PawJoy" />

        <div
            v-if="status === 'verification-link-sent'"
            class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center gap-3"
        >
            <CheckCircle2 class="w-5 h-5 text-green-600 shrink-0" />
            <span>A new verification link has been sent to your email address.</span>
        </div>

        <div class="space-y-4 text-center">
            <form @submit.prevent="submit">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full flex items-center justify-center gap-2 bg-[#c8566b] hover:bg-[#b04860] active:scale-[0.99] disabled:bg-gray-200 disabled:text-gray-400 text-white font-semibold py-3.5 rounded-full shadow-lg shadow-rose-200/70 hover:shadow-xl hover:shadow-rose-300/80 transition-all duration-200 text-sm cursor-pointer disabled:cursor-not-allowed"
                >
                    <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                    <MailCheck v-else class="w-4 h-4" />
                    <span>{{ form.processing ? 'Sending...' : 'Resend Verification Email' }}</span>
                </button>
            </form>

            <div class="pt-3 border-t border-gray-100">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="text-xs font-semibold text-gray-500 hover:text-red-600 transition-colors inline-flex items-center gap-1.5 cursor-pointer"
                >
                    <LogOut class="w-3.5 h-3.5" />
                    <span>Log out</span>
                </Link>
            </div>
        </div>
    </AuthLayout>
</template>
