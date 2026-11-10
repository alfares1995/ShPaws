<script setup lang="ts">
import { ref } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AuthLayout from '@/layouts/AuthLayout.vue'
import { Lock, Eye, EyeOff, Loader2, ArrowRight } from 'lucide-vue-next'

const form = useForm({
    password: '',
})

const showPassword = ref(false)

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => {
            form.reset()
        },
    })
}
</script>

<template>
    <AuthLayout
        title="Confirm Password"
        description="This is a secure area. Please confirm your password before continuing."
    >
        <Head title="Confirm Password – PawJoy" />

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                    Password <span class="text-[#c8566b]">*</span>
                </label>
                <div class="relative">
                    <Lock class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                    <input
                        id="password"
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        autofocus
                        autocomplete="current-password"
                        placeholder="••••••••"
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

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full flex items-center justify-center gap-2 bg-[#c8566b] hover:bg-[#b04860] active:scale-[0.99] disabled:bg-gray-200 disabled:text-gray-400 text-white font-semibold py-3.5 rounded-full shadow-lg shadow-rose-200/70 hover:shadow-xl hover:shadow-rose-300/80 transition-all duration-200 text-sm cursor-pointer disabled:cursor-not-allowed"
            >
                <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                <span>{{ form.processing ? 'Confirming...' : 'Confirm Password' }}</span>
                <ArrowRight v-if="!form.processing" class="w-4 h-4" />
            </button>
        </form>
    </AuthLayout>
</template>
