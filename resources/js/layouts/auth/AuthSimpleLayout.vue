<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import NavMenu from '@/components/customer/NavMenu.vue';
import Footer from '@/components/customer/Footer.vue';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="min-h-screen bg-[#fdf7f8] flex flex-col justify-between" style="font-family: 'Inter', sans-serif;">
        <!-- Customer Nav Menu -->
        <NavMenu />

        <!-- Main Auth Content Area -->
        <main class="flex-1 relative pt-24 pb-16 px-4 sm:px-6 lg:px-8 flex items-center justify-center overflow-hidden">
            <!-- Decorative soft background blur blobs -->
            <div class="absolute -top-16 -right-16 w-80 h-80 bg-rose-200/30 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -bottom-10 -left-10 w-80 h-80 bg-pink-100/50 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative w-full max-w-md mx-auto">
                <div class="bg-white rounded-3xl shadow-xl shadow-rose-100/60 border border-rose-100 p-8 sm:p-10">
                    <!-- Paw Icon & Header -->
                    <div class="flex flex-col items-center text-center mb-6">
                        <Link :href="route('home')" class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#fdf1f3] to-rose-100 text-[#c8566b] mb-4 shadow-sm hover:scale-105 transition-transform duration-200">
                            <span class="text-2xl">🐾</span>
                        </Link>
                        <h1 v-if="title" class="text-2xl sm:text-3xl font-extrabold text-gray-800 tracking-tight" style="font-family: 'Playfair Display', serif;">
                            {{ title }}
                        </h1>
                        <p v-if="description" class="text-sm text-gray-500 mt-2 leading-relaxed max-w-xs">
                            {{ description }}
                        </p>
                    </div>

                    <!-- Slot for Form Content -->
                    <slot />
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
