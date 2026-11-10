<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <div class="pt-16 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

      <!-- Header -->
      <div class="mb-8">
        <nav class="flex items-center gap-2 text-xs text-gray-400 mb-3">
          <a href="/" class="hover:text-[#c8566b] transition-colors">Home</a>
          <span>/</span>
          <span class="text-[#c8566b] font-medium">My Messages</span>
        </nav>
        <h1 class="text-2xl font-extrabold text-gray-800" style="font-family:'Playfair Display',serif;">My Messages</h1>
        <p class="text-sm text-gray-400 mt-1">View your support conversations and track admin replies.</p>
      </div>

      <!-- Flash success -->
      <Transition name="fade">
        <div v-if="flash?.success"
             class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 text-sm">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
          </svg>
          {{ flash.success }}
        </div>
      </Transition>

      <!-- Empty state -->
      <div v-if="tickets.length === 0"
           class="bg-white rounded-2xl border border-rose-100 shadow-sm py-20 text-center">
        <div class="text-5xl mb-4">🐾</div>
        <h2 class="text-lg font-semibold text-gray-700 mb-2">No messages yet</h2>
        <p class="text-sm text-gray-400 mb-6">Have a question? We'd love to hear from you.</p>
        <a href="/contact"
           class="inline-flex items-center gap-2 bg-[#c8566b] text-white font-semibold px-6 py-2.5 rounded-full hover:bg-[#b04860] transition-all duration-200 text-sm">
          Send a Message
        </a>
      </div>

      <!-- Tickets list -->
      <div v-else class="space-y-4">
        <a v-for="ticket in tickets" :key="ticket.id"
           :href="`/contact/messages/${ticket.id}`"
           class="block bg-white rounded-2xl border border-rose-100 shadow-sm p-5 hover:border-[#c8566b]/30 hover:shadow-lg hover:shadow-rose-100/60 transition-all duration-300 hover:-translate-y-0.5 group">
          <div class="flex items-start justify-between gap-4">
            <!-- Left: Info -->
            <div class="flex items-start gap-4 flex-1 min-w-0">
              <!-- Status dot -->
              <div class="mt-1 w-2.5 h-2.5 rounded-full shrink-0"
                   :class="{
                     'bg-amber-400': ticket.status === 'open',
                     'bg-green-400': ticket.status === 'replied',
                     'bg-gray-300':  ticket.status === 'closed',
                   }">
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-semibold text-gray-800 text-sm truncate group-hover:text-[#c8566b] transition-colors">
                  {{ ticket.subject }}
                </p>
                <p class="text-xs text-gray-400 mt-0.5 truncate">
                  {{ ticket.message.substring(0, 80) }}{{ ticket.message.length > 80 ? '…' : '' }}
                </p>
              </div>
            </div>

            <!-- Right: meta -->
            <div class="text-right shrink-0 space-y-1.5">
              <!-- Status badge -->
              <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full"
                    :class="{
                      'bg-amber-100 text-amber-700': ticket.status === 'open',
                      'bg-green-100 text-green-700': ticket.status === 'replied',
                      'bg-gray-100  text-gray-500':  ticket.status === 'closed',
                    }">
                {{ ticket.status === 'replied' ? '✓ Replied' : ticket.status.charAt(0).toUpperCase() + ticket.status.slice(1) }}
              </span>
              <!-- Date + reply count -->
              <p class="text-[10px] text-gray-400">{{ fmtDate(ticket.created_at) }}</p>
              <p class="text-[10px] text-gray-400">{{ ticket.replies.length }} message{{ ticket.replies.length !== 1 ? 's' : '' }}</p>
            </div>
          </div>

          <!-- "New reply" banner if admin replied -->
          <div v-if="ticket.status === 'replied' && ticket.replies.length"
               class="mt-3 bg-[#fdf1f3] border border-rose-100 rounded-xl px-4 py-2.5 flex items-center gap-2">
            <div class="w-5 h-5 rounded-full bg-[#c8566b] flex items-center justify-center shrink-0">
              <span class="text-white text-[10px] font-bold">🐾</span>
            </div>
            <p class="text-xs text-gray-600">
              <span class="font-semibold text-[#c8566b]">Support Team replied:</span>
              "{{ ticket.replies[ticket.replies.length - 1]?.message?.substring(0, 60) }}…"
            </p>
          </div>
        </a>

        <!-- New message button -->
        <div class="pt-2 text-center">
          <a href="/contact"
             class="inline-flex items-center gap-2 border-2 border-rose-200 text-[#c8566b] font-semibold px-6 py-2.5 rounded-full hover:border-[#c8566b] hover:bg-rose-50 transition-all duration-200 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Message
          </a>
        </div>
      </div>
    </div>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer  from '@/components/customer/Footer.vue'

interface Reply   { id: number; message: string; is_admin: boolean; created_at: string }
interface Ticket  { id: number; subject: string; message: string; status: string; created_at: string; replies: Reply[] }

defineProps<{ tickets: Ticket[] }>()

const page  = usePage()
const flash = computed(() => page.props.flash as any)

const fmtDate = (d: string) => new Date(d).toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' })
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap');
.fade-enter-active, .fade-leave-active { transition: opacity 0.4s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
