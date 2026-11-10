<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <div class="pt-20 pb-16 px-4 sm:px-6 lg:px-8 max-w-xl mx-auto">
      <!-- Breadcrumb -->
      <nav class="flex items-center gap-2 text-xs text-gray-400 mb-6">
        <a href="/" class="hover:text-[#c8566b] transition-colors">Home</a>
        <span>/</span>
        <a href="/contact" class="hover:text-[#c8566b] transition-colors">Contact</a>
        <span>/</span>
        <span class="text-[#c8566b] font-medium">Track Ticket</span>
      </nav>

      <div class="bg-white rounded-3xl border border-rose-100 shadow-sm overflow-hidden p-8 sm:p-10">
        <div class="text-center mb-8">
          <div class="w-14 h-14 rounded-2xl bg-[#fdf1f3] text-[#c8566b] flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <h1 class="text-2xl sm:text-3xl font-bold text-gray-800" style="font-family:'Playfair Display',serif;">
            Track Your Message
          </h1>
          <p class="text-xs sm:text-sm text-gray-500 mt-2 leading-relaxed">
            Enter your reference number and email to check your message status and read our team's response.
          </p>
        </div>

        <!-- Error alert -->
        <div v-if="form.errors.ticket" class="mb-6 bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm rounded-2xl p-4 flex items-start gap-3">
          <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <p>{{ form.errors.ticket }}</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
          <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">
              Ticket Reference Number <span class="text-[#c8566b]">*</span>
            </label>
            <div class="relative">
              <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-mono text-sm">#</span>
              <input
                v-model="form.ticket"
                type="text"
                required
                placeholder="00012 or 12"
                class="w-full pl-8 pr-4 py-3 rounded-2xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
              />
            </div>
            <p class="text-[11px] text-gray-400 mt-1">This was given when you sent your message.</p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">
              Your Email Address <span class="text-[#c8566b]">*</span>
            </label>
            <input
              v-model="form.email"
              type="email"
              required
              placeholder="jane@example.com"
              class="w-full px-4 py-3 rounded-2xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all"
            />
            <p class="text-[11px] text-gray-400 mt-1">Must match the email you used when contacting us.</p>
          </div>

          <button
            type="submit"
            :disabled="form.processing"
            class="w-full mt-2 bg-[#c8566b] hover:bg-[#b04860] disabled:bg-gray-200 text-white font-semibold py-3.5 rounded-full transition-all duration-200 text-sm flex items-center justify-center gap-2 shadow-md hover:shadow-rose-200"
          >
            <svg v-if="form.processing" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
            <span v-else>View Message & Replies</span>
          </button>
        </form>

        <div class="mt-8 pt-6 border-t border-rose-100 text-center">
          <p class="text-xs text-gray-500">
            Have a registered account?
            <a href="/login" class="text-[#c8566b] font-semibold hover:underline">Log in</a>
            to view all your tickets in one place.
          </p>
        </div>
      </div>
    </div>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer from '@/components/customer/Footer.vue'

const props = defineProps<{
  initialTicket?: string | number
  initialEmail?: string
}>()

const form = useForm({
  ticket: props.initialTicket ? String(props.initialTicket) : '',
  email: props.initialEmail || '',
})

const submit = () => {
  form.get(route('contact.track'), {
    preserveState: true,
  })
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600;700&display=swap');
</style>
