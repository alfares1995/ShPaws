<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <div class="pt-16 flex items-center justify-center min-h-screen px-4">
      <div class="max-w-lg w-full text-center">

        <!-- Animated paw / tick -->
        <div class="relative mx-auto w-28 h-28 mb-8">
          <!-- Outer ring -->
          <div class="absolute inset-0 rounded-full bg-[#fdf1f3] animate-ping opacity-30"></div>
          <div class="relative w-full h-full rounded-full bg-[#fdf1f3] border-4 border-[#c8566b]/20 flex items-center justify-center">
            <svg class="w-14 h-14 text-[#c8566b]" viewBox="0 0 40 40" fill="currentColor">
              <ellipse cx="13" cy="10" rx="4" ry="5.5"/>
              <ellipse cx="27" cy="10" rx="4" ry="5.5"/>
              <ellipse cx="7"  cy="20" rx="3.5" ry="4.5"/>
              <ellipse cx="33" cy="20" rx="3.5" ry="4.5"/>
              <path d="M20 38C12 38 6 31 6 24C6 18 12 14 20 14C28 14 34 18 34 24C34 31 28 38 20 38Z"/>
            </svg>
          </div>
        </div>

        <!-- Success text -->
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-3"
            style="font-family:'Playfair Display',serif;">
          Order Placed! 🎉
        </h1>
        <p class="text-gray-500 text-sm leading-relaxed mb-2">
          Thank you for your order! Your pup's toys are on their way.
        </p>

        <!-- Order number pill -->
        <div v-if="orderNumber" class="inline-flex items-center gap-2 bg-white border border-rose-200 rounded-full px-5 py-2 text-sm font-semibold text-gray-700 shadow-sm mt-2 mb-8">
          <svg class="w-4 h-4 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
          </svg>
          Order #{{ orderNumber }}
        </div>

        <!-- What's next cards -->
        <div class="grid grid-cols-3 gap-3 mb-8">
          <div v-for="step in nextSteps" :key="step.label"
               class="bg-white rounded-2xl border border-rose-100 p-4 flex flex-col items-center gap-2 text-center shadow-sm">
            <div class="w-10 h-10 rounded-full bg-[#fdf1f3] flex items-center justify-center" v-html="step.icon"></div>
            <p class="text-xs font-semibold text-gray-700 leading-tight">{{ step.label }}</p>
            <p class="text-[10px] text-gray-400 leading-snug">{{ step.desc }}</p>
          </div>
        </div>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
          <a href="/"
             class="inline-flex items-center justify-center gap-2 bg-[#c8566b] text-white font-semibold px-7 py-3 rounded-full hover:bg-[#b04860] hover:shadow-lg hover:shadow-rose-200 transition-all duration-200 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Back to Home
          </a>
          <a href="/products"
             class="inline-flex items-center justify-center gap-2 border-2 border-rose-200 text-[#c8566b] font-semibold px-7 py-3 rounded-full hover:border-[#c8566b] hover:bg-rose-50 transition-all duration-200 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            Continue Shopping
          </a>
        </div>

        <!-- Decorative paw prints -->
        <div class="mt-12 flex justify-center gap-3 opacity-20" aria-hidden="true">
          <span v-for="i in 3" :key="i" class="text-3xl">🐾</span>
        </div>
      </div>
    </div>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer from '@/components/customer/Footer.vue'

defineProps<{
  orderId?:     number
  orderNumber?: string
  order?:       any
}>()

const nextSteps = [
  {
    icon: `<svg class="w-5 h-5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>`,
    label: 'Confirmation Email',
    desc: 'Check your inbox for order details',
  },
  {
    icon: `<svg class="w-5 h-5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>`,
    label: 'Packing & Dispatch',
    desc: "We're getting your toys ready",
  },
  {
    icon: `<svg class="w-5 h-5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
    label: 'Delivery',
    desc: 'Arrives within 2–4 working days',
  },
]
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600;700&display=swap');
</style>
