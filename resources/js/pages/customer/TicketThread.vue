<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <div class="pt-16 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

      <!-- Back + header -->
      <div class="mb-6">
        <nav class="flex items-center gap-2 text-xs text-gray-400 mb-3">
          <a href="/" class="hover:text-[#c8566b] transition-colors">Home</a>
          <span>/</span>
          <a v-if="!isGuest" href="/contact/messages" class="hover:text-[#c8566b] transition-colors">My Messages</a>
          <a v-else href="/contact/track" class="hover:text-[#c8566b] transition-colors">Track Ticket</a>
          <span>/</span>
          <span class="text-[#c8566b] font-medium">#{{ String(ticket.id).padStart(5,'0') }}</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h1 class="text-xl font-bold text-gray-800">{{ ticket.subject }}</h1>
            <p class="text-xs text-gray-400 mt-0.5">Opened {{ fmtDate(ticket.created_at) }} · Reference #{{ String(ticket.id).padStart(5,'0') }}</p>
          </div>
          <!-- Status badge -->
          <span class="self-start sm:self-center inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full"
                :class="{
                  'bg-amber-100 text-amber-700 border border-amber-200': ticket.status === 'open',
                  'bg-green-100 text-green-700 border border-green-200': ticket.status === 'replied',
                  'bg-gray-100  text-gray-500  border border-gray-200':  ticket.status === 'closed',
                }">
            <span class="w-1.5 h-1.5 rounded-full"
                  :class="{ 'bg-amber-400': ticket.status==='open', 'bg-green-400': ticket.status==='replied', 'bg-gray-400': ticket.status==='closed' }">
            </span>
            {{ ticket.status.charAt(0).toUpperCase() + ticket.status.slice(1) }}
          </span>
        </div>
      </div>

      <!-- Flash -->
      <Transition name="fade">
        <div v-if="flash?.success"
             class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 text-sm">
          <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
          </svg>
          {{ flash.success }}
        </div>
      </Transition>

      <!-- Conversation thread -->
      <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden mb-5">
        <div class="px-6 py-4 border-b border-rose-100 bg-[#fdf7f8]">
          <h2 class="text-sm font-semibold text-gray-700">Conversation</h2>
        </div>

        <div class="p-6 space-y-6">

          <!-- Original message -->
          <div class="flex gap-4">
            <div class="w-9 h-9 rounded-full bg-rose-100 text-[#c8566b] flex items-center justify-center shrink-0 text-sm font-bold">
              {{ ticket.name.charAt(0).toUpperCase() }}
            </div>
            <div class="flex-1">
              <div class="flex items-baseline gap-2 mb-1.5">
                <span class="text-sm font-semibold text-gray-800">You</span>
                <span class="text-xs text-gray-400">{{ fmtDate(ticket.created_at) }}</span>
              </div>
              <div class="bg-[#fdf7f8] border border-rose-100 rounded-2xl rounded-tl-none px-4 py-3 text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">
                {{ ticket.message }}
              </div>
            </div>
          </div>

          <!-- Reply bubbles -->
          <div v-for="reply in ticket.replies" :key="reply.id"
               :class="reply.is_admin ? 'flex gap-4 flex-row-reverse' : 'flex gap-4'">
            <!-- Avatar -->
            <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 text-sm font-bold"
                 :class="reply.is_admin ? 'bg-[#c8566b] text-white' : 'bg-rose-100 text-[#c8566b]'">
              {{ reply.is_admin ? '🐾' : ticket.name.charAt(0).toUpperCase() }}
            </div>
            <!-- Bubble -->
            <div class="flex-1 max-w-[85%]" :class="reply.is_admin ? 'ml-auto items-end flex flex-col' : ''">
              <div class="flex items-baseline gap-2 mb-1.5" :class="reply.is_admin ? 'flex-row-reverse' : ''">
                <span class="text-sm font-semibold text-gray-800">{{ reply.is_admin ? 'SHPAWS Support' : 'You' }}</span>
                <span class="text-xs text-gray-400">{{ fmtDate(reply.created_at) }}</span>
              </div>
              <div class="px-4 py-3 text-sm leading-relaxed whitespace-pre-wrap rounded-2xl"
                   :class="reply.is_admin
                     ? 'bg-[#c8566b] text-white rounded-tr-none'
                     : 'bg-[#fdf7f8] border border-rose-100 text-gray-700 rounded-tl-none'">
                {{ reply.message }}
              </div>
            </div>
          </div>

          <!-- No replies yet -->
          <div v-if="ticket.replies.length === 0"
               class="text-center py-8">
            <div class="w-12 h-12 rounded-full bg-[#fdf1f3] flex items-center justify-center mx-auto mb-3">
              <svg class="w-6 h-6 text-[#c8566b]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <p class="text-sm text-gray-500 font-medium">Waiting for reply</p>
            <p class="text-xs text-gray-400 mt-1">Our team will get back to you within 24 hours on working days.</p>
          </div>
        </div>
      </div>

      <!-- Reply form (if ticket open/replied) -->
      <div v-if="ticket.status !== 'closed'" class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-rose-100 bg-[#fdf7f8]">
          <h2 class="text-sm font-semibold text-gray-700">Send a Follow-up</h2>
        </div>
        <form @submit.prevent="submit" class="p-6 space-y-4">
          <div>
            <textarea v-model="replyForm.message" rows="4" required
                      placeholder="Type your message here…"
                      class="w-full px-4 py-3 rounded-xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200 resize-none">
            </textarea>
            <p v-if="replyForm.errors.message" class="mt-1 text-xs text-red-500">{{ replyForm.errors.message }}</p>
          </div>
          <div class="flex items-center justify-end">
            <button type="submit" :disabled="replyForm.processing"
                    class="flex items-center gap-2 bg-[#c8566b] disabled:bg-gray-200 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#b04860] hover:shadow-md hover:shadow-rose-200 active:scale-[0.99] transition-all duration-200">
              <svg v-if="replyForm.processing" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
              </svg>
              {{ replyForm.processing ? 'Sending…' : 'Send Reply' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Closed notice -->
      <div v-else class="bg-gray-50 border border-gray-200 rounded-2xl px-6 py-5 text-center text-sm text-gray-500">
        <p class="font-medium text-gray-600 mb-1">This ticket is closed</p>
        <p class="text-xs">Need further help? <a href="/contact" class="text-[#c8566b] hover:underline font-medium">Open a new message</a>.</p>
      </div>

    </div>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer  from '@/components/customer/Footer.vue'

interface Reply  { id: number; message: string; is_admin: boolean; created_at: string; user?: { name: string } }
interface Ticket { id: number; name: string; email: string; subject: string; message: string; status: string; created_at: string; replies: Reply[] }

const props = defineProps<{
  ticket: Ticket
  isGuest?: boolean
  guestEmail?: string
}>()

const page  = usePage()
const flash = computed(() => page.props.flash as any)

const replyForm = useForm({
  message: '',
  email: props.guestEmail || '',
})

const submit = () => {
  if (props.isGuest && props.guestEmail) {
    replyForm.email = props.guestEmail
  }
  replyForm.post(`/contact/messages/${props.ticket.id}/reply`, {
    preserveScroll: true,
    onSuccess: () => replyForm.reset('message'),
  })
}

const fmtDate = (d: string) => new Date(d).toLocaleString('en-GB', {
  day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
})
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&display=swap');
.fade-enter-active, .fade-leave-active { transition: opacity 0.4s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
