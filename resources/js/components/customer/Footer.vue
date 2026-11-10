<script lang="ts" setup>
import { Link } from '@inertiajs/vue3'
import Logo from './Logo.vue'

const quickLinks = [
  { name: 'Home',       href: '/' },
  { name: 'Shop',       href: '/products' },
  { name: 'About Us',   href: '/about' },
  { name: 'Contact Us', href: '/contact' },
]

const serviceLinks = [
  { name: 'Customer Service', href: '#' },
  { name: 'Returns',          href: '#' },
  { name: 'Shipping Info',    href: '#' },
  { name: 'FAQ',              href: '#' },
]
</script>

<template>
  <footer class="bg-[#fdf1f3] border-t border-rose-100 pt-14 pb-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-10">

        <!-- Brand -->
        <div class="col-span-1 md:col-span-1">
          <Logo />
          <p class="text-sm text-gray-500 mt-4 leading-relaxed">
            We're passionate about providing high-quality, fun and safe toys that help dogs play, stay active, and feel loved — because they truly are family.
          </p>
          <!-- Social Icons -->
          <div class="flex gap-3 mt-5">
            <a href="https://facebook.com" target="_blank" class="w-8 h-8 rounded-full bg-[#f4d0d7] flex items-center justify-center text-[#c8566b] hover:bg-[#c8566b] hover:text-white transition-colors duration-200 text-sm">f</a>
            <a href="https://twitter.com" target="_blank" class="w-8 h-8 rounded-full bg-[#f4d0d7] flex items-center justify-center text-[#c8566b] hover:bg-[#c8566b] hover:text-white transition-colors duration-200 text-sm font-bold">𝕏</a>
            <a href="https://instagram.com" target="_blank" class="w-8 h-8 rounded-full bg-[#f4d0d7] flex items-center justify-center text-[#c8566b] hover:bg-[#c8566b] hover:text-white transition-colors duration-200 text-sm">ig</a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest mb-4">Quick Links</h3>
          <ul class="space-y-2.5">
            <li v-for="link in quickLinks" :key="link.name">
              <Link :href="link.href" class="text-sm text-gray-500 hover:text-[#c8566b] transition-colors duration-200">
                {{ link.name }}
              </Link>
            </li>
          </ul>
        </div>

        <!-- Customer Service -->
        <div>
          <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest mb-4">Customer Service</h3>
          <ul class="space-y-2.5">
            <li v-for="link in serviceLinks" :key="link.name">
              <Link :href="link.href" class="text-sm text-gray-500 hover:text-[#c8566b] transition-colors duration-200">
                {{ link.name }}
              </Link>
            </li>
          </ul>
        </div>

        <!-- Newsletter -->
        <div>
          <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest mb-4">Stay in the Loop</h3>
          <p class="text-sm text-gray-500 mb-3">Get paw-some deals and new arrivals straight to your inbox.</p>
          <div class="flex flex-col gap-2">
            <input
              type="email"
              placeholder="Your email address"
              class="w-full px-4 py-2.5 rounded-full border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/30 bg-white"
            />
            <button class="w-full bg-[#c8566b] hover:bg-[#b04860] text-white text-sm font-semibold py-2.5 rounded-full transition-colors duration-200">
              Subscribe
            </button>
          </div>
        </div>
      </div>

      <!-- Divider & Copyright -->
      <div class="border-t border-rose-100 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
        <p class="text-xs text-gray-400">© {{ new Date().getFullYear() }} ShPaws. All rights reserved.</p>
        <div class="flex items-center gap-1 text-xs text-gray-400">
          <span>Made with</span>
          <span class="text-[#c8566b]">♥</span>
          <span>for dog lovers</span>
        </div>
      </div>
    </div>
  </footer>
</template>