<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <!-- ── Hero ─────────────────────────────────── -->
    <section class="relative pt-16 bg-[#fdf1f3] overflow-hidden">
      <div class="absolute inset-0 opacity-20" style="background-image:url('/images/about_hero_bg.jpg'); background-size:cover;" aria-hidden="true"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-[#fdf1f3]/60 to-[#fdf7f8]" aria-hidden="true"></div>
      <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <nav class="flex justify-center gap-2 text-xs text-gray-400 mb-5">
          <a href="/" class="hover:text-[#c8566b] transition-colors">Home</a>
          <span>/</span>
          <span class="text-[#c8566b] font-medium">Contact</span>
        </nav>
        <div class="flex items-center justify-center gap-3 mb-3">
          <span class="h-px w-10 bg-[#e8b4be]"></span>
          <span class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]">Get in Touch</span>
          <span class="h-px w-10 bg-[#e8b4be]"></span>
        </div>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-800 mb-3" style="font-family:'Playfair Display',serif;">
          We'd Love to Hear<br/>From You
        </h1>
        <p class="text-gray-500 text-sm max-w-md mx-auto leading-relaxed mb-5">
          Have a question about our toys, an order, or just want to say hello? Send us a message and we'll get back to you soon. 🐾
        </p>

        <!-- Track ticket pill -->
        <a
          :href="authUser ? '/contact/messages' : '/contact/track'"
          class="inline-flex items-center gap-2 bg-white/80 hover:bg-white text-xs font-semibold text-[#c8566b] px-4 py-2 rounded-full border border-rose-200 shadow-sm transition-all duration-200"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
          <span>{{ authUser ? 'View My Messages & Replies' : 'Already sent a message? Track your reply' }} →</span>
        </a>
      </div>
    </section>

    <!-- ── Main Content ──────────────────────────── -->
    <section class="py-14 px-4 sm:px-6 lg:px-8">
      <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-10">

        <!-- Contact info cards -->
        <div class="space-y-5">
          <div v-for="info in contactInfo" :key="info.label"
               class="bg-white rounded-2xl border border-rose-100 p-5 flex items-start gap-4 hover:shadow-lg hover:shadow-rose-100/60 transition-all duration-300">
            <div class="w-11 h-11 rounded-xl bg-[#fdf1f3] flex items-center justify-center shrink-0">
              <span class="text-[#c8566b]" v-html="info.icon"></span>
            </div>
            <div>
              <p class="text-xs font-bold uppercase tracking-widest text-gray-500 mb-0.5">{{ info.label }}</p>
              <p class="text-sm font-semibold text-gray-800">{{ info.value }}</p>
              <p class="text-xs text-gray-400 mt-0.5">{{ info.sub }}</p>
            </div>
          </div>

          <!-- FAQ teaser -->
          <div class="bg-[#fdf1f3] rounded-2xl border border-rose-100 p-5">
            <p class="text-xs font-bold uppercase tracking-widest text-[#c8566b] mb-2">Quick Answer?</p>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Check our FAQ for instant answers about shipping, returns and toy safety.</p>
            <a href="#" class="text-xs font-semibold text-[#c8566b] hover:underline flex items-center gap-1">
              Browse FAQs
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden">
            <div class="px-7 py-5 border-b border-rose-100 bg-[#fdf7f8]">
              <h2 class="font-bold text-gray-800">Send Us a Message</h2>
              <p class="text-xs text-gray-400 mt-0.5">We reply within 24 hours on working days</p>
            </div>

            <!-- Success message -->
            <Transition name="fade">
              <div v-if="successMsg" class="mx-7 mt-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
                <p>{{ successMsg }}</p>
              </div>
            </Transition>

            <form @submit.prevent="submit" class="p-7 space-y-5">
              <!-- Name + Email -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">
                    Your Name <span class="text-[#c8566b]">*</span>
                  </label>
                  <input v-model="form.name" type="text" required placeholder="Jane Smith"
                         class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                         :class="form.errors.name ? 'border-red-300 focus:ring-red-100' : 'border-rose-200 focus:border-[#c8566b] focus:ring-[#c8566b]/20'" />
                  <p v-if="form.errors.name" class="mt-1 text-xs text-red-500">{{ form.errors.name }}</p>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">
                    Email Address <span class="text-[#c8566b]">*</span>
                  </label>
                  <input v-model="form.email" type="email" required placeholder="jane@example.com"
                         class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                         :class="form.errors.email ? 'border-red-300 focus:ring-red-100' : 'border-rose-200 focus:border-[#c8566b] focus:ring-[#c8566b]/20'" />
                  <p v-if="form.errors.email" class="mt-1 text-xs text-red-500">{{ form.errors.email }}</p>
                </div>
              </div>

              <!-- Subject -->
              <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">
                  Subject <span class="text-[#c8566b]">*</span>
                </label>
                <select v-model="form.subject" required
                        class="w-full px-4 py-2.5 rounded-xl border text-sm bg-white focus:outline-none focus:ring-2 transition-all duration-200"
                        :class="form.errors.subject ? 'border-red-300 focus:ring-red-100' : 'border-rose-200 focus:border-[#c8566b] focus:ring-[#c8566b]/20'">
                  <option value="" disabled>Select a topic…</option>
                  <option value="Order Enquiry">Order Enquiry</option>
                  <option value="Product Question">Product Question</option>
                  <option value="Return / Refund">Return / Refund</option>
                  <option value="Shipping Information">Shipping Information</option>
                  <option value="Toy Safety">Toy Safety</option>
                  <option value="Other">Other</option>
                </select>
                <p v-if="form.errors.subject" class="mt-1 text-xs text-red-500">{{ form.errors.subject }}</p>
              </div>

              <!-- Message -->
              <div>
                <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">
                  Message <span class="text-[#c8566b]">*</span>
                </label>
                <textarea v-model="form.message" required rows="5"
                          placeholder="Tell us how we can help…"
                          class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200 resize-none"
                          :class="form.errors.message ? 'border-red-300 focus:ring-red-100' : 'border-rose-200 focus:border-[#c8566b] focus:ring-[#c8566b]/20'">
                </textarea>
                <div class="flex justify-between items-center mt-1">
                  <p v-if="form.errors.message" class="text-xs text-red-500">{{ form.errors.message }}</p>
                  <p class="text-xs text-gray-400 ml-auto">{{ form.message.length }} / 5000</p>
                </div>
              </div>

              <!-- Submit -->
              <button type="submit"
                      :disabled="form.processing"
                      class="w-full flex items-center justify-center gap-2 bg-[#c8566b] disabled:bg-gray-200 disabled:text-gray-400 text-white font-semibold py-3.5 rounded-full hover:bg-[#b04860] hover:shadow-lg hover:shadow-rose-200 active:scale-[0.99] transition-all duration-200">
                <svg v-if="form.processing" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                {{ form.processing ? 'Sending…' : 'Send Message' }}
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer  from '@/components/customer/Footer.vue'

const page = usePage()
const authUser = computed(() => (page.props.auth as any)?.user)
const successMsg = computed(() => page.props.flash?.success as string | undefined)

const form = useForm({
  name:    authUser.value?.name || '',
  email:   authUser.value?.email || '',
  subject: '',
  message: '',
})

const submit = () => {
  form.post(route('contact.store'), {
    preserveScroll: true,
    onSuccess: () => form.reset(),
  })
}

const contactInfo = [
  {
    label: 'Email Us',
    value: 'hello@shpaws.co.uk',
    sub:   'We reply within 24 hours',
    icon:  `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>`,
  },
  {
    label: 'Working Hours',
    value: 'Mon – Fri, 9am – 5pm',
    sub:   'UK time (GMT/BST)',
    icon:  `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
  },
  {
    label: 'Location',
    value: 'United Kingdom',
    sub:   'Shipping across the UK',
    icon:  `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>`,
  },
]
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600;700&display=swap');
.fade-enter-active, .fade-leave-active { transition: opacity 0.4s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
