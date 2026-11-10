<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer from '@/components/customer/Footer.vue'
import {
    User,
    Mail,
    Lock,
    ShieldCheck,
    Eye,
    EyeOff,
    Loader2,
    ArrowRight,
    Sparkles,
    Heart,
    Truck,
    Gift
} from 'lucide-vue-next'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <Head title="Sign Up – PawJoy" />

    <div class="min-h-screen bg-[#fdf7f8] flex flex-col justify-between" style="font-family: 'Inter', sans-serif;">
        <!-- Customer Top Navigation -->
        <NavMenu />

        <!-- Main Auth Section -->
        <main class="flex-1 relative pt-24 pb-16 px-4 sm:px-6 lg:px-8 flex items-center justify-center overflow-hidden">
            <!-- Ambient blurred lighting decorations -->
            <div class="absolute -top-20 -right-20 w-96 h-96 bg-rose-200/35 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -bottom-16 -left-16 w-96 h-96 bg-pink-100/60 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative max-w-4xl w-full mx-auto">
                <!-- Breadcrumbs -->
                <nav class="flex items-center gap-2 text-xs text-gray-400 mb-6 pl-1">
                    <Link href="/" class="hover:text-[#c8566b] transition-colors">Home</Link>
                    <span>/</span>
                    <span class="text-[#c8566b] font-medium">Create Account</span>
                </nav>

                <!-- Auth Split-Card Container -->
                <div class="bg-white rounded-3xl shadow-2xl shadow-rose-100/70 border border-rose-100 overflow-hidden flex flex-col md:flex-row">
                    <!-- Left Hero / Brand Perks Banner (Desktop) -->
                    <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-[#fdf1f3] via-[#fae8ec] to-[#f9dde3] p-8 lg:p-10 flex-col justify-between border-r border-rose-100/80 relative">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/80 border border-rose-200 text-[#c8566b] text-xs font-semibold shadow-xs mb-4">
                                <span>🐶</span>
                                <span>Join the Family</span>
                            </div>

                            <h2 class="text-2xl lg:text-3xl font-extrabold text-gray-800 leading-tight mb-3" style="font-family: 'Playfair Display', serif;">
                                Pamper Your Pup<br />
                                <span class="text-[#c8566b]">With Love</span>
                            </h2>
                            <p class="text-xs lg:text-sm text-gray-600 leading-relaxed">
                                Create your free account today and give your four-legged companion the safe, joyful playtime they deserve.
                            </p>
                        </div>

                        <!-- Cute Hero Dog Artwork -->
                        <div class="py-6 flex justify-center">
                            <img
                                src="/images/products_hero_dog.png"
                                alt="Playful dog with ball"
                                class="w-48 lg:w-56 object-contain drop-shadow-xl hover:scale-105 transition-transform duration-300"
                            />
                        </div>

                        <!-- Member Perks Checklist -->
                        <div class="space-y-2.5 pt-2 border-t border-rose-200/50 text-xs text-gray-600 font-medium">
                            <div class="flex items-center gap-2">
                                <Gift class="w-4 h-4 text-[#c8566b] shrink-0" />
                                <span>Special surprises & welcome treats</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <Heart class="w-4 h-4 text-[#c8566b] shrink-0" />
                                <span>Save favorites & dog wishlists</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <Truck class="w-4 h-4 text-[#c8566b] shrink-0" />
                                <span>Free UK delivery on orders over £35</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Form Column -->
                    <div class="w-full md:w-7/12 p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
                        <!-- Mobile Paw Badge -->
                        <div class="md:hidden inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-rose-50 text-[#c8566b] text-2xl mb-4 border border-rose-100 shadow-xs">
                            🐾
                        </div>

                        <div class="mb-6">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight" style="font-family: 'Playfair Display', serif;">
                                Create Your Account
                            </h1>
                            <p class="text-sm text-gray-500 mt-1.5">
                                It only takes a minute to join the PawJoy family.
                            </p>
                        </div>

                        <!-- Registration Form -->
                        <form @submit.prevent="submit" class="space-y-4">
                            <!-- Full Name Field -->
                            <div>
                                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                                    Full Name <span class="text-[#c8566b]">*</span>
                                </label>
                                <div class="relative">
                                    <User class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                                    <input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        required
                                        autofocus
                                        autocomplete="name"
                                        placeholder="e.g. Sarah Jenkins"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.name }"
                                    />
                                </div>
                                <p v-if="form.errors.name" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                                    <span>⚠️</span> {{ form.errors.name }}
                                </p>
                            </div>

                            <!-- Email Field -->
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
                                        autocomplete="email"
                                        placeholder="sarah@example.com"
                                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.email }"
                                    />
                                </div>
                                <p v-if="form.errors.email" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                                    <span>⚠️</span> {{ form.errors.email }}
                                </p>
                            </div>

                            <!-- Password Field -->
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
                                        autocomplete="new-password"
                                        placeholder="At least 8 characters"
                                        class="w-full pl-10 pr-11 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.password }"
                                    />
                                    <button
                                        type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-1"
                                        :title="showPassword ? 'Hide password' : 'Show password'"
                                    >
                                        <EyeOff v-if="showPassword" class="w-4 h-4" />
                                        <Eye v-else class="w-4 h-4" />
                                    </button>
                                </div>
                                <p v-if="form.errors.password" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                                    <span>⚠️</span> {{ form.errors.password }}
                                </p>
                            </div>

                            <!-- Confirm Password Field -->
                            <div>
                                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1.5">
                                    Confirm Password <span class="text-[#c8566b]">*</span>
                                </label>
                                <div class="relative">
                                    <ShieldCheck class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" />
                                    <input
                                        id="password_confirmation"
                                        v-model="form.password_confirmation"
                                        :type="showPasswordConfirmation ? 'text' : 'password'"
                                        required
                                        autocomplete="new-password"
                                        placeholder="Repeat your password"
                                        class="w-full pl-10 pr-11 py-3 rounded-xl border border-gray-200 bg-gray-50/50 hover:bg-white text-gray-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200"
                                        :class="{ 'border-rose-400 bg-rose-50/30': form.errors.password_confirmation }"
                                    />
                                    <button
                                        type="button"
                                        @click="showPasswordConfirmation = !showPasswordConfirmation"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors p-1"
                                        :title="showPasswordConfirmation ? 'Hide password' : 'Show password'"
                                    >
                                        <EyeOff v-if="showPasswordConfirmation" class="w-4 h-4" />
                                        <Eye v-else class="w-4 h-4" />
                                    </button>
                                </div>
                                <p v-if="form.errors.password_confirmation" class="text-xs text-rose-500 mt-1.5 font-medium flex items-center gap-1">
                                    <span>⚠️</span> {{ form.errors.password_confirmation }}
                                </p>
                            </div>

                            <!-- Terms Notice -->
                            <p class="text-[11px] text-gray-500 leading-relaxed pt-1">
                                By creating an account, you agree to PawJoy's
                                <a href="#" class="text-[#c8566b] underline hover:text-[#b04860]">Terms of Service</a>
                                and
                                <a href="#" class="text-[#c8566b] underline hover:text-[#b04860]">Privacy Policy</a>.
                            </p>

                            <!-- Submit Button -->
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="w-full flex items-center justify-center gap-2 bg-[#c8566b] hover:bg-[#b04860] active:scale-[0.99] disabled:bg-gray-200 disabled:text-gray-400 text-white font-semibold py-3.5 rounded-full shadow-lg shadow-rose-200/70 hover:shadow-xl hover:shadow-rose-300/80 transition-all duration-200 text-sm cursor-pointer disabled:cursor-not-allowed mt-2"
                            >
                                <Loader2 v-if="form.processing" class="w-4 h-4 animate-spin" />
                                <span>{{ form.processing ? 'Creating account...' : 'Create My Account' }}</span>
                                <ArrowRight v-if="!form.processing" class="w-4 h-4" />
                            </button>
                        </form>

                        <!-- Switch to Login -->
                        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                            <p class="text-xs text-gray-500">
                                Already have a PawJoy account?
                                <Link
                                    :href="route('login')"
                                    class="text-[#c8566b] font-semibold hover:text-[#b04860] hover:underline ml-1 inline-flex items-center gap-0.5"
                                >
                                    Sign in here <ArrowRight class="w-3 h-3" />
                                </Link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Customer Footer -->
        <Footer />
    </div>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600;700&display=swap');
</style>
