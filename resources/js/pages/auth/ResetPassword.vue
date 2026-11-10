<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { Mail, Lock, ShieldCheck, Eye, EyeOff, Loader2, ArrowRight } from 'lucide-vue-next'

interface Props {
    token: string;
    email: string;
}

const props = defineProps<Props>()

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
})

const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation')
        },
    })
}
</script>

<template>
    <AuthLayout
        title="Reset Password"
        description="Please choose a strong new password for your PawJoy account."
    >
        <Head title="Reset Password – PawJoy" />

        <form @submit.prevent="submit" class="space-y-4">
            <!-- Email (readonly) -->
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                    Email Address
                </label>
                <div class="relative">
                    <Mail class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        readonly
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-100/70 text-gray-600 text-sm cursor-not-allowed"
                    />
                </div>
                <p v-if="form.errors.email" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                    <span>⚠️</span> {{ form.errors.email }}
                </p>
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                    New Password <span class="text-[#c8566b]">*</span>
                </label>
                <div class="relative">
                    <Lock class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        autofocus
                        autocomplete="new-password"
                        placeholder="At least 8 characters"
                        class="w-full pl-10 pr-11 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.password }"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-1"
                    >
                        <EyeOff v-if="showPassword" class="w-4 h-4" />
                        <Eye v-else class="w-4 h-4" />
                    </button>
                </div>
                <p v-if="form.errors.password" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                    <span>⚠️</span> {{ form.errors.password }}
                </p>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                    Confirm New Password <span class="text-[#c8566b]">*</span>
                </label>
                <div class="relative">
                    <ShieldCheck class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="showPasswordConfirmation ? 'text' : 'password'"
                        required
                        autocomplete="new-password"
                        placeholder="Repeat your new password"
                        class="w-full pl-10 pr-11 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.password_confirmation }"
                    />
                    <button
                        type="button"
                        @click="showPasswordConfirmation = !showPasswordConfirmation"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-1"
                    >
                        <EyeOff v-if="showPasswordConfirmation" class="w-4 h-4" />
                        <Eye v-else class="w-4 h-4" />
                    </button>
                </div>
                <p v-if="form.errors.password_confirmation" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                    <span>⚠️</span> {{ form.errors.password_confirmation }}
                </p>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                :disabled="form.processing"
                class="w-full flex items-center justify-center gap-2 bg-[#c8566b] hover:bg-[#b04860] active:scale-[0.99] disabled:bg-gray-200 disabled:text-gray-400 text-white font-semibold py-3.5 rounded-full shadow-lg shadow-rose-200/70 hover:shadow-xl hover:shadow-rose-300/80 transition-all duration-200 text-sm cursor-pointer disabled:cursor-not-allowed mt-2"
            >
                <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                <span>{{ form.processing ? 'Resetting password...' : 'Reset My Password' }}</span>
                <ArrowRight v-if="!form.processing" class="w-4 h-4" />
            </button>
        </form>
    </AuthLayout>
</template>
