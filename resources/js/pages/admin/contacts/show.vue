<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import { ArrowLeft } from 'lucide-vue-next'

interface Reply { id: number; message: string; is_admin: boolean; created_at: string; user?: { name: string } }
interface Ticket {
  id: number; name: string; email: string; subject: string
  message: string; status: string; created_at: string
  replies: Reply[]
}

const props = defineProps<{ ticket: Ticket }>()

const replyForm = useForm({ message: '' })

const submit = () => {
  replyForm.post(`/admin/contacts/${props.ticket.id}/reply`, {
    preserveScroll: true,
    onSuccess: () => replyForm.reset(),
  })
}

const updateStatus = (status: string) => {
  router.patch(`/admin/contacts/${props.ticket.id}/status`, { status }, { preserveScroll: true })
}

const fmtDate = (d: string) => new Date(d).toLocaleString('en-GB', {
  day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
})

const statusColor = (s: string) => {
  if (s === 'open')    return 'bg-amber-100 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800/60'
  if (s === 'replied') return 'bg-green-100 dark:bg-green-950/40 text-green-700 dark:text-green-300 border-green-200 dark:border-green-800/60'
  return 'bg-gray-100 dark:bg-neutral-800 text-gray-500 dark:text-neutral-400 border-gray-200 dark:border-neutral-700'
}
</script>

<template>
  <Head :title="`Ticket #${ticket.id} – ${ticket.name}`" />
  <AdminLayout :breadcrumbs="[
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Contact Messages', href: '/admin/contacts' },
    { title: `#${ticket.id} – ${ticket.name}`, href: '' },
  ]">
    <div class="p-6 space-y-6 max-w-4xl mx-auto">

      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
          <div class="flex items-center gap-3 mb-1.5">
            <Link
              href="/admin/contacts"
              class="p-2 rounded-xl border border-gray-200 dark:border-neutral-700 hover:bg-gray-100 dark:hover:bg-neutral-800 text-gray-500 dark:text-neutral-400 transition-colors"
              title="Back to Messages"
            >
              <ArrowLeft class="w-4 h-4" />
            </Link>
            <h1 class="text-xl font-bold font-serif text-gray-900 dark:text-white">{{ ticket.subject }}</h1>
          </div>
          <p class="text-sm text-gray-500 dark:text-neutral-400 pl-11">
            From <span class="font-semibold text-gray-700 dark:text-neutral-200">{{ ticket.name }}</span>
            ({{ ticket.email }}) · {{ fmtDate(ticket.created_at) }}
          </p>
        </div>

        <!-- Status control -->
        <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
          <span class="text-xs text-gray-500 dark:text-neutral-400 font-medium">Status:</span>
          <div class="flex items-center gap-1.5">
            <button
              v-for="s in ['open','replied','closed']"
              :key="s"
              @click="updateStatus(s)"
              class="text-xs font-semibold px-3 py-1.5 rounded-full border transition-all duration-200 cursor-pointer"
              :class="ticket.status === s
                ? statusColor(s) + ' shadow-sm'
                : 'bg-white dark:bg-neutral-800 border-gray-200 dark:border-neutral-700 text-gray-400 dark:text-neutral-400 hover:border-gray-300 dark:hover:border-neutral-600'"
            >
              {{ s.charAt(0).toUpperCase() + s.slice(1) }}
            </button>
          </div>
        </div>
      </div>

      <!-- Conversation thread -->
      <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-neutral-800 bg-gray-50/60 dark:bg-neutral-800/40">
          <h2 class="font-semibold text-gray-800 dark:text-white text-sm">Conversation Thread</h2>
        </div>

        <div class="p-6 space-y-5">

          <!-- Original customer message -->
          <div class="flex gap-4">
            <div class="w-9 h-9 rounded-full bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center shrink-0 text-sm font-bold text-[#c8566b]">
              {{ ticket.name.charAt(0).toUpperCase() }}
            </div>
            <div class="flex-1">
              <div class="flex items-baseline gap-2 mb-1">
                <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ ticket.name }}</span>
                <span class="text-xs text-gray-400 dark:text-neutral-400">{{ fmtDate(ticket.created_at) }}</span>
                <span class="text-xs bg-rose-50 dark:bg-rose-950/40 text-[#c8566b] dark:text-rose-400 border border-rose-100 dark:border-rose-900/40 px-2 py-0.5 rounded-full font-medium">Customer</span>
              </div>
              <div class="bg-[#fdf7f8] dark:bg-neutral-800/70 border border-rose-100 dark:border-neutral-700 rounded-2xl rounded-tl-none px-4 py-3 text-sm text-gray-700 dark:text-neutral-200 leading-relaxed whitespace-pre-wrap">
                {{ ticket.message }}
              </div>
            </div>
          </div>

          <!-- Replies -->
          <div
            v-for="reply in ticket.replies"
            :key="reply.id"
            :class="reply.is_admin ? 'flex gap-4 flex-row-reverse' : 'flex gap-4'"
          >
            <!-- Avatar -->
            <div
              class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 text-sm font-bold shadow-sm"
              :class="reply.is_admin ? 'bg-[#c8566b] text-white' : 'bg-rose-100 dark:bg-rose-950/50 text-[#c8566b]'"
            >
              {{ reply.is_admin ? '🐾' : ticket.name.charAt(0).toUpperCase() }}
            </div>
            <!-- Bubble -->
            <div class="flex-1 max-w-2xl">
              <div class="flex items-baseline gap-2 mb-1" :class="reply.is_admin ? 'flex-row-reverse' : ''">
                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                  {{ reply.is_admin ? (reply.user?.name ?? 'Support Team') : ticket.name }}
                </span>
                <span class="text-xs text-gray-400 dark:text-neutral-400">{{ fmtDate(reply.created_at) }}</span>
                <span
                  v-if="reply.is_admin"
                  class="text-xs bg-[#c8566b]/10 dark:bg-[#c8566b]/20 text-[#c8566b] dark:text-rose-300 border border-[#c8566b]/20 px-2 py-0.5 rounded-full font-medium"
                >
                  Support Team
                </span>
              </div>
              <div
                class="px-4 py-3 text-sm leading-relaxed whitespace-pre-wrap rounded-2xl"
                :class="reply.is_admin
                  ? 'bg-[#c8566b] text-white rounded-tr-none ml-auto shadow-sm'
                  : 'bg-[#fdf7f8] dark:bg-neutral-800/70 border border-rose-100 dark:border-neutral-700 text-gray-700 dark:text-neutral-200 rounded-tl-none'"
              >
                {{ reply.message }}
              </div>
            </div>
          </div>

          <!-- Empty replies -->
          <div v-if="ticket.replies.length === 0" class="text-center py-6 text-gray-400 dark:text-neutral-500 text-sm">
            <div class="text-3xl mb-2">💬</div>
            No replies yet — be the first to respond!
          </div>
        </div>
      </div>

      <!-- Reply box -->
      <div v-if="ticket.status !== 'closed'" class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-neutral-800 bg-gray-50/60 dark:bg-neutral-800/40">
          <h2 class="font-semibold text-gray-800 dark:text-white text-sm">Reply to Customer</h2>
        </div>
        <form @submit.prevent="submit" class="p-6 space-y-4">
          <!-- Success flash -->
          <div
            v-if="replyForm.recentlySuccessful"
            class="flex items-center gap-2 bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-800/60 text-green-700 dark:text-green-300 text-sm rounded-xl px-4 py-3"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            Reply sent successfully!
          </div>

          <div>
            <textarea
              v-model="replyForm.message"
              rows="4"
              required
              placeholder="Type your reply here…"
              class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200 resize-none"
            ></textarea>
            <p v-if="replyForm.errors.message" class="mt-1 text-xs text-rose-500">{{ replyForm.errors.message }}</p>
          </div>

          <div class="flex items-center justify-between">
            <p class="text-xs text-gray-400 dark:text-neutral-400">This reply will be visible in the customer's ticket thread.</p>
            <button
              type="submit"
              :disabled="replyForm.processing"
              class="flex items-center gap-2 bg-[#c8566b] disabled:bg-gray-200 dark:disabled:bg-neutral-800 text-white text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#b04860] hover:shadow-lg hover:shadow-rose-500/20 active:scale-[0.99] transition-all duration-200 cursor-pointer disabled:cursor-not-allowed"
            >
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
      <div v-else class="bg-gray-50 dark:bg-neutral-800/50 border border-gray-200 dark:border-neutral-700 rounded-2xl px-6 py-4 text-center text-sm text-gray-500 dark:text-neutral-400">
        This ticket is <strong>closed</strong>. Change status above to reply.
      </div>

    </div>
  </AdminLayout>
</template>
