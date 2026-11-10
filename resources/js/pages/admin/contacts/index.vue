<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'

interface Ticket {
  id: number; name: string; email: string; subject: string
  status: string; created_at: string; latest_reply?: any
}

const props = defineProps<{
  tickets: { data: Ticket[]; from: number; to: number; total: number; current_page: number; last_page: number; prev_page_url: string | null; next_page_url: string | null; links: any[] }
  filters: { status?: string; search?: string }
  counts: { open: number; replied: number; closed: number }
}>()

const search = ref(props.filters.search ?? '')
const status = ref(props.filters.status ?? '')

let searchTimer: ReturnType<typeof setTimeout>
watch(search, (val) => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => applyFilters(), 400)
})

const applyFilters = () => {
  router.get('/admin/contacts', { search: search.value, status: status.value }, { preserveState: true, preserveScroll: true })
}

const statusColor = (s: string) => {
  if (s === 'open')    return 'bg-amber-100 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60'
  if (s === 'replied') return 'bg-green-100 dark:bg-green-950/40 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800/60'
  return 'bg-gray-100 dark:bg-neutral-800 text-gray-500 dark:text-neutral-400 border border-gray-200 dark:border-neutral-700'
}
const statusDot = (s: string) => {
  if (s === 'open')    return 'bg-amber-400'
  if (s === 'replied') return 'bg-green-400'
  return 'bg-gray-300 dark:bg-neutral-500'
}

const fmtDate = (d: string) => new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })

const deleteTicket = (id: number) => {
  if (!confirm('Delete this ticket? This cannot be undone.')) return
  router.delete(`/admin/contacts/${id}`)
}
</script>

<template>
  <Head title="Contact Messages" />
  <AdminLayout :breadcrumbs="[
    { title: 'Admin Dashboard', href: '/admin/dashboard' },
    { title: 'Contact Messages', href: '/admin/contacts' }
  ]">
    <div class="p-6 space-y-6">

      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold font-serif text-gray-900 dark:text-white">Contact Messages</h1>
          <p class="text-sm text-gray-500 dark:text-neutral-400 mt-0.5">Manage customer enquiries and reply to support tickets</p>
        </div>
        <!-- Stats pills -->
        <div class="flex items-center gap-2 flex-wrap">
          <span class="inline-flex items-center gap-1.5 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 text-amber-700 dark:text-amber-300 text-xs font-semibold px-3 py-1.5 rounded-full">
            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
            {{ counts.open }} Open
          </span>
          <span class="inline-flex items-center gap-1.5 bg-green-50 dark:bg-green-950/30 border border-green-200 dark:border-green-800/60 text-green-700 dark:text-green-300 text-xs font-semibold px-3 py-1.5 rounded-full">
            <span class="w-2 h-2 rounded-full bg-green-400"></span>
            {{ counts.replied }} Replied
          </span>
          <span class="inline-flex items-center gap-1.5 bg-gray-100 dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 text-gray-500 dark:text-neutral-400 text-xs font-semibold px-3 py-1.5 rounded-full">
            <span class="w-2 h-2 rounded-full bg-gray-400 dark:bg-neutral-500"></span>
            {{ counts.closed }} Closed
          </span>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
          <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 dark:text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          <input
            v-model="search"
            type="text"
            placeholder="Search by name, email or subject…"
            class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b]"
          />
        </div>
        <select
          v-model="status"
          @change="applyFilters"
          class="px-4 py-2 text-sm rounded-xl border border-gray-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] cursor-pointer"
        >
          <option value="">All Statuses</option>
          <option value="open">Open</option>
          <option value="replied">Replied</option>
          <option value="closed">Closed</option>
        </select>
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-100 dark:border-neutral-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50/80 dark:bg-neutral-800/60 border-b border-gray-100 dark:border-neutral-800">
              <tr>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase tracking-wider">#</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase tracking-wider">Customer</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase tracking-wider hidden md:table-cell">Subject</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase tracking-wider">Status</th>
                <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase tracking-wider hidden lg:table-cell">Received</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 dark:text-neutral-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-neutral-800">
              <tr v-if="tickets.data.length === 0">
                <td colspan="6" class="px-5 py-16 text-center text-gray-400 dark:text-neutral-500 text-sm">
                  <div class="text-4xl mb-3">🐾</div>
                  No messages found
                </td>
              </tr>
              <tr
                v-for="ticket in tickets.data"
                :key="ticket.id"
                class="hover:bg-gray-50/60 dark:hover:bg-neutral-800/40 transition-colors duration-100"
              >
                <td class="px-5 py-3.5 text-gray-400 dark:text-neutral-500 text-xs font-mono">#{{ ticket.id }}</td>
                <td class="px-5 py-3.5">
                  <p class="font-semibold text-gray-900 dark:text-white text-sm">{{ ticket.name }}</p>
                  <p class="text-xs text-gray-400 dark:text-neutral-400">{{ ticket.email }}</p>
                </td>
                <td class="px-5 py-3.5 hidden md:table-cell">
                  <p class="text-gray-700 dark:text-neutral-300 text-sm truncate max-w-[240px]">{{ ticket.subject }}</p>
                </td>
                <td class="px-5 py-3.5">
                  <span
                    class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full"
                    :class="statusColor(ticket.status)"
                  >
                    <span class="w-1.5 h-1.5 rounded-full" :class="statusDot(ticket.status)"></span>
                    {{ ticket.status.charAt(0).toUpperCase() + ticket.status.slice(1) }}
                  </span>
                </td>
                <td class="px-5 py-3.5 hidden lg:table-cell text-xs text-gray-400 dark:text-neutral-400">{{ fmtDate(ticket.created_at) }}</td>
                <td class="px-5 py-3.5 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link
                      :href="`/admin/contacts/${ticket.id}`"
                      class="inline-flex items-center gap-1 text-xs font-semibold text-[#c8566b] border border-rose-200 dark:border-rose-900/60 px-3 py-1.5 rounded-full hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                      </svg>
                      Reply
                    </Link>
                    <button
                      @click="deleteTicket(ticket.id)"
                      class="text-xs font-semibold text-red-500 dark:text-red-400 border border-red-200 dark:border-red-950/60 p-1.5 rounded-full hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors"
                      title="Delete Ticket"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="tickets.last_page > 1" class="px-5 py-4 border-t border-gray-100 dark:border-neutral-800 flex items-center justify-between">
          <p class="text-xs text-gray-400 dark:text-neutral-400">Showing {{ tickets.from }}–{{ tickets.to }} of {{ tickets.total }}</p>
          <div class="flex items-center gap-1.5">
            <Link
              v-if="tickets.prev_page_url"
              :href="tickets.prev_page_url"
              class="px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-neutral-300 border border-gray-200 dark:border-neutral-700 rounded-full hover:border-[#c8566b] hover:text-[#c8566b] transition-colors"
            >
              ← Prev
            </Link>
            <span class="text-xs text-gray-500 dark:text-neutral-400 px-2">Page {{ tickets.current_page }} of {{ tickets.last_page }}</span>
            <Link
              v-if="tickets.next_page_url"
              :href="tickets.next_page_url"
              class="px-3 py-1.5 text-xs font-medium text-gray-600 dark:text-neutral-300 border border-gray-200 dark:border-neutral-700 rounded-full hover:border-[#c8566b] hover:text-[#c8566b] transition-colors"
            >
              Next →
            </Link>
          </div>
        </div>
      </div>

    </div>
  </AdminLayout>
</template>
