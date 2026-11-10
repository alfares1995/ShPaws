<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <div class="pt-16 flex items-center justify-center min-h-screen px-4">
      <div class="max-w-lg w-full text-center">

        <!-- Icon -->
        <div class="relative mx-auto w-24 h-24 mb-7">
          <div class="absolute inset-0 rounded-full bg-[#fdf1f3] animate-ping opacity-20"></div>
          <div class="relative w-full h-full rounded-full bg-[#fdf1f3] border-4 border-[#c8566b]/20 flex items-center justify-center">
            <svg class="w-12 h-12 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          </div>
        </div>

        <!-- Heading -->
        <h1 class="text-3xl font-extrabold text-gray-800 mb-2" style="font-family:'Playfair Display',serif;">
          Message Sent! 🐾
        </h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-6">
          Thanks for reaching out! Our team will get back to you as soon as possible.
        </p>

        <!-- Ticket reference -->
        <div class="inline-flex items-center gap-2 bg-white border border-rose-200 rounded-full px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm mb-6">
          <svg class="w-4 h-4 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
          </svg>
          Reference: <span class="text-[#c8566b]">#{{ String(ticketId).padStart(5, '0') }}</span>
        </div>

        <!-- What's next info card -->
        <div class="bg-white rounded-2xl border border-rose-100 shadow-sm p-6 text-left mb-7 space-y-4">
          <h2 class="font-bold text-gray-700 text-sm">What happens next?</h2>

          <div class="flex items-start gap-3">
            <div class="w-7 h-7 rounded-full bg-[#fdf1f3] flex items-center justify-center shrink-0">
              <svg class="w-3.5 h-3.5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-700">We'll reply to your email</p>
              <p class="text-xs text-gray-400 mt-0.5">
                Our team will respond to <span class="font-medium text-gray-600">{{ email }}</span> within 24 hours on working days.
              </p>
            </div>
          </div>

          <div class="flex items-start gap-3">
            <div class="w-7 h-7 rounded-full bg-[#fdf1f3] flex items-center justify-center shrink-0">
              <svg class="w-3.5 h-3.5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <div>
              <p class="text-sm font-semibold text-gray-700">Have an account?</p>
              <p class="text-xs text-gray-400 mt-0.5">
                <a :href="route('login')" class="text-[#c8566b] font-medium hover:underline">Sign in</a>
                to view your messages and track replies directly in your account.
              </p>
            </div>
          </div>
        </div>

        <!-- CTAs -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
          <a :href="`/contact/track?ticket=${ticketId}&email=${encodeURIComponent(email)}`" class="inline-flex items-center gap-2 bg-[#c8566b] text-white font-semibold px-6 py-2.5 rounded-full hover:bg-[#b04860] shadow-md hover:shadow-rose-200 transition-all duration-200 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            View Thread & Replies
          </a>
          <a href="/products" class="inline-flex items-center gap-2 border-2 border-rose-200 text-[#c8566b] font-semibold px-6 py-2.5 rounded-full hover:border-[#c8566b] hover:bg-rose-50 transition-all duration-200 text-sm">
            Continue Shopping
          </a>
        </div>

        <!-- Paw decoration -->
        <div class="flex justify-center gap-2 mt-10 opacity-20" aria-hidden="true">
          <span class="text-3xl">🐾</span>
          <span class="text-3xl">🐾</span>
          <span class="text-3xl">🐾</span>
        </div>
      </div>
    </div>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { route } from 'ziggy-js'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer  from '@/components/customer/Footer.vue'

defineProps<{ ticketId: number; email: string }>()
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap');
</style>
