<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <!-- ═══════════════════════════════════════════
         HERO HEADER
    ═══════════════════════════════════════════ -->
    <section class="relative pt-16 overflow-hidden">
      <!-- Watercolour background -->
      <div
        class="absolute inset-0 bg-cover bg-center opacity-30"
        style="background-image: url('/images/about_hero_bg.jpg');"
        aria-hidden="true"
      ></div>
      <!-- Gradient overlay -->
      <div class="absolute inset-0 bg-gradient-to-b from-[#fdf1f3]/80 to-[#fdf7f8]" aria-hidden="true"></div>

      <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <!-- Breadcrumb -->
        <nav class="flex justify-center items-center gap-2 text-xs text-gray-400 mb-6">
          <a href="/" class="hover:text-[#c8566b] transition-colors">Home</a>
          <span>/</span>
          <span class="text-[#c8566b] font-medium">About Us</span>
        </nav>

        <!-- Logo mark -->
        <div class="flex justify-center mb-5">
          <div class="flex items-center gap-2">
            <svg class="w-10 h-10" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="13" cy="10" rx="4" ry="5.5" fill="#c8566b"/>
              <ellipse cx="27" cy="10" rx="4" ry="5.5" fill="#c8566b"/>
              <ellipse cx="7"  cy="20" rx="3.5" ry="4.5" fill="#c8566b"/>
              <ellipse cx="33" cy="20" rx="3.5" ry="4.5" fill="#c8566b"/>
              <path d="M20 38C12 38 6 31 6 24C6 18 12 14 20 14C28 14 34 18 34 24C34 31 28 38 20 38Z" fill="#c8566b"/>
            </svg>
          </div>
        </div>

        <h1 class="text-5xl sm:text-6xl font-extrabold tracking-tight text-gray-800 mb-4"
            style="font-family:'Playfair Display',serif; letter-spacing: 0.08em;">
          SHPAWS
        </h1>
        <div class="flex items-center justify-center gap-3 mb-4">
          <span class="h-px w-12 bg-[#e8b4be]"></span>
          <p class="text-sm font-semibold tracking-[0.25em] uppercase text-[#c8566b]">The Story Behind SHPAWS</p>
          <span class="h-px w-12 bg-[#e8b4be]"></span>
        </div>
        <p class="text-gray-500 text-sm max-w-sm mx-auto leading-relaxed">
          Built from love, research and a little Pomeranian who changed everything.
        </p>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         MAIN STORY SECTION
    ═══════════════════════════════════════════ -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-start">

          <!-- Left: Pomeranian image + decorative card -->
          <div class="relative">
            <!-- Main photo -->
            <div class="rounded-3xl overflow-hidden shadow-2xl shadow-rose-100 border border-rose-100">
              <img
                src="/images/about_pomeranian.jpg"
                alt="Our Pomeranian — the inspiration behind SHPAWS"
                class="w-full object-cover aspect-[4/5]"
              />
            </div>

            <!-- Floating quote card -->
            <div class="absolute -bottom-6 -right-4 lg:-right-10 bg-white rounded-2xl shadow-xl border border-rose-100 px-5 py-4 max-w-[220px]">
              <p class="text-xs text-gray-500 leading-relaxed italic">
                "Every companion deserves the very best — suitable, appropriate and thoughtfully chosen."
              </p>
              <div class="mt-2 flex items-center gap-2">
                <div class="w-6 h-6 rounded-full bg-[#fdf1f3] flex items-center justify-center">
                  <svg class="w-3.5 h-3.5 text-[#c8566b]" viewBox="0 0 40 40" fill="currentColor">
                    <ellipse cx="13" cy="10" rx="4" ry="5.5"/>
                    <ellipse cx="27" cy="10" rx="4" ry="5.5"/>
                    <ellipse cx="7"  cy="20" rx="3.5" ry="4.5"/>
                    <ellipse cx="33" cy="20" rx="3.5" ry="4.5"/>
                    <path d="M20 38C12 38 6 31 6 24C6 18 12 14 20 14C28 14 34 18 34 24C34 31 28 38 20 38Z"/>
                  </svg>
                </div>
                <span class="text-[10px] font-bold text-[#c8566b] tracking-wide uppercase">SHPAWS</span>
              </div>
            </div>

            <!-- Decorative blob -->
            <div class="absolute -top-6 -left-6 w-32 h-32 bg-rose-100/50 rounded-full blur-3xl pointer-events-none -z-10" aria-hidden="true"></div>
          </div>

          <!-- Right: Story text -->
          <div class="space-y-6 pt-2 lg:pt-4">

            <!-- Opening paragraph -->
            <div class="prose prose-sm max-w-none">
              <p class="text-gray-600 leading-[1.9] text-[15px]">
                SHPAWS was created from a personal realisation: every dog is different, and their needs can vary significantly depending on their breed, size and lifestyle.
              </p>
            </div>

            <!-- Highlighted blockquote -->
            <blockquote class="border-l-4 border-[#c8566b] pl-5 py-1">
              <p class="text-gray-700 leading-[1.9] text-[15px] italic">
                It wasn't until I welcomed my own Pomeranian into my life that I truly understood just how different toy breeds can be. From grooming and dietary requirements to lifestyle needs, toys and accessories, there was so much research involved in making sure everything I chose was suitable, appropriate and safe.
              </p>
            </blockquote>

            <p class="text-gray-600 leading-[1.9] text-[15px]">
              What began as my own journey of learning soon inspired the idea behind SHPAWS.
            </p>

            <p class="text-gray-600 leading-[1.9] text-[15px]">
              SHPAWS was created to take away the stress, uncertainty and anxiety that can come with welcoming a new dog into your home — particularly for owners who may be experiencing a toy breed for the first time.
            </p>

            <p class="text-gray-600 leading-[1.9] text-[15px]">
              We understand how overwhelming it can be knowing what to buy, what is suitable, and what your new companion actually needs. That's why our bundles are carefully researched and thoughtfully put together, with the aim of providing owners with a convenient, reliable and considered starting point.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         VALUES SECTION
    ═══════════════════════════════════════════ -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-[#fdf1f3]">
      <div class="max-w-5xl mx-auto">

        <!-- Section header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-3 mb-3">
            <span class="h-px w-10 bg-[#e8b4be]"></span>
            <h2 class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]">What We Stand For</h2>
            <span class="h-px w-10 bg-[#e8b4be]"></span>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <div
            v-for="value in values"
            :key="value.title"
            class="bg-white rounded-2xl p-7 border border-rose-100 hover:border-[#c8566b]/30 hover:shadow-xl hover:shadow-rose-100/60 transition-all duration-300 hover:-translate-y-1 group"
          >
            <div class="w-12 h-12 rounded-2xl bg-[#fdf1f3] flex items-center justify-center mb-5 group-hover:bg-[#c8566b] transition-colors duration-300">
              <span class="group-hover:text-white transition-colors duration-300 text-[#c8566b]" v-html="value.icon"></span>
            </div>
            <h3 class="font-bold text-gray-800 mb-2 text-sm">{{ value.title }}</h3>
            <p class="text-gray-500 text-xs leading-relaxed">{{ value.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         MORE STORY / CLOSING PARAGRAPHS
    ═══════════════════════════════════════════ -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-white">
      <div class="max-w-3xl mx-auto space-y-7">

        <!-- Sub-header -->
        <div class="text-center mb-10">
          <div class="flex items-center justify-center gap-3 mb-3">
            <span class="h-px w-10 bg-[#e8b4be]"></span>
            <h2 class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]">Our Promise</h2>
            <span class="h-px w-10 bg-[#e8b4be]"></span>
          </div>
        </div>

        <p class="text-gray-600 leading-[1.9] text-[15px] text-center">
          Every SHPAWS bundle is created with passion, care and love, with careful consideration given to the specific needs of the companion it is designed for.
        </p>

        <p class="text-gray-600 leading-[1.9] text-[15px] text-center">
          Our goal is to make those first days and weeks a little easier, giving busy or anxious dog owners peace of mind while allowing them to focus on what matters most — enjoying life with their new companion.
        </p>

        <!-- Highlighted statement -->
        <div class="bg-[#fdf1f3] rounded-2xl border border-rose-100 px-8 py-7 text-center">
          <p class="text-gray-700 leading-[1.9] text-[15px] font-medium">
            At SHPAWS, we believe every companion deserves the very best, and that the very best should also be suitable, appropriate and thoughtfully chosen.
          </p>
        </div>

        <p class="text-gray-600 leading-[1.9] text-[15px] text-center">
          SHPAWS — taking the stress out of getting started, so you can focus on the love that comes with your new companion.
        </p>

        <!-- Divider -->
        <div class="flex justify-center pt-4">
          <span class="h-px w-24 bg-[#e8b4be]"></span>
        </div>

        <!-- Founder signature -->
        <div class="text-center pt-2">
          <p class="text-gray-400 text-xs uppercase tracking-widest mb-3">With love,</p>
          <p class="text-[#c8566b]" style="font-family:'Dancing Script',cursive; font-size: 2rem; line-height:1.2;">
            Shannon Catherine Hankin
          </p>
          <p class="text-gray-400 text-xs mt-2 tracking-wide">Founder, SHPAWS</p>
        </div>

        <!-- Paw decoration -->
        <div class="flex justify-center gap-3 pt-4 opacity-20" aria-hidden="true">
          <span class="text-3xl">🐾</span>
          <span class="text-3xl">🐾</span>
          <span class="text-3xl">🐾</span>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         CTA BANNER
    ═══════════════════════════════════════════ -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-[#fdf1f3] relative overflow-hidden">
      <!-- Decorative blobs -->
      <div class="absolute -left-10 top-1/2 -translate-y-1/2 w-48 h-48 bg-rose-200/30 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
      <div class="absolute -right-10 top-1/2 -translate-y-1/2 w-48 h-48 bg-pink-100/40 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

      <div class="relative max-w-2xl mx-auto text-center">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4"
            style="font-family:'Playfair Display',serif;">
          Ready to Find the<br/>Perfect Toy?
        </h2>
        <p class="text-gray-500 text-sm leading-relaxed mb-8 max-w-md mx-auto">
          Browse our carefully curated collection of dog toys, all thoughtfully selected for different breeds, sizes and play styles.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
          <a href="/products"
             class="inline-flex items-center gap-2 bg-[#c8566b] text-white font-semibold px-8 py-3.5 rounded-full hover:bg-[#b04860] hover:shadow-lg hover:shadow-rose-200 transition-all duration-300 hover:-translate-y-0.5 text-sm">
            Shop Our Toys
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
          </a>
          <a href="/chat"
             class="inline-flex items-center gap-2 border-2 border-rose-200 text-[#c8566b] font-semibold px-8 py-3.5 rounded-full hover:border-[#c8566b] hover:bg-rose-50 transition-all duration-300 text-sm">
            Get in Touch
          </a>
        </div>
      </div>
    </section>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer  from '@/components/customer/Footer.vue'

const values = [
  {
    title: 'Passion & Care',
    desc:  "Every bundle is created with love and careful consideration for the specific needs of the companion it's designed for.",
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>`,
  },
  {
    title: 'Thoughtful Research',
    desc:  'We go the extra mile researching what is safe, suitable and appropriate for your companion so you don\'t have to.',
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>`,
  },
  {
    title: 'Peace of Mind',
    desc:  'We exist to take away the overwhelm, giving you a convenient and reliable starting point for life with your new dog.',
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>`,
  },
]
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700&display=swap');
</style>
