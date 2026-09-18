<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <!-- ─── Page Header ─────────────────────────────────── -->
    <div class="pt-16 bg-[#fdf1f3] border-b border-rose-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-gray-400 mb-3">
          <a href="/" class="hover:text-[#c8566b] transition-colors">Home</a>
          <span>/</span>
          <a href="/products" class="hover:text-[#c8566b] transition-colors">Shop</a>
          <span>/</span>
          <span class="text-[#c8566b] font-medium">Checkout</span>
        </nav>

        <!-- Steps -->
        <div class="flex items-center gap-0 mt-4">
          <div v-for="(step, i) in steps" :key="step" class="flex items-center">
            <div class="flex items-center gap-2">
              <div
                class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300"
                :class="i === 0 ? 'bg-[#c8566b] text-white shadow-md shadow-rose-200' : 'bg-white border-2 border-rose-200 text-gray-400'"
              >{{ i + 1 }}</div>
              <span class="text-xs font-medium hidden sm:block" :class="i === 0 ? 'text-[#c8566b]' : 'text-gray-400'">{{ step }}</span>
            </div>
            <div v-if="i < steps.length - 1" class="w-10 sm:w-16 h-px mx-2 bg-rose-100"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── Main Content ─────────────────────────────────── -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

      <!-- Empty cart state -->
      <div v-if="!cartItems || cartItems.length === 0" class="py-24 text-center">
        <div class="text-7xl mb-5">🐾</div>
        <h2 class="text-xl font-bold text-gray-700 mb-2">Your cart is empty</h2>
        <p class="text-gray-400 text-sm mb-7">Add some toys before checking out!</p>
        <a href="/products" class="inline-block bg-[#c8566b] text-white font-semibold px-8 py-3 rounded-full hover:bg-[#b04860] transition-colors">
          Shop Our Toys
        </a>
      </div>

      <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- ══ LEFT: Form ══════════════════════════════════ -->
        <div class="lg:col-span-2 space-y-6">

          <!-- Error Alert -->
          <div v-if="form.errors.checkout || form.errors.cart"
               class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293z" clip-rule="evenodd"/>
            </svg>
            <p>{{ form.errors.checkout || form.errors.cart }}</p>
          </div>

          <form @submit.prevent="submitOrder" class="space-y-6">

            <!-- ── Contact Info ─────────────────── -->
            <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden">
              <div class="flex items-center gap-3 px-6 py-4 border-b border-rose-100 bg-[#fdf7f8]">
                <div class="w-8 h-8 rounded-full bg-[#c8566b] text-white flex items-center justify-center text-sm font-bold">1</div>
                <h2 class="font-bold text-gray-800">Contact Information</h2>
              </div>
              <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- First Name -->
                <div>
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">First Name <span class="text-[#c8566b]">*</span></label>
                  <input v-model="form.first_name" type="text" required
                         placeholder="Jane"
                         class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                         :class="form.errors.first_name ? 'border-red-400 focus:ring-red-200' : 'border-rose-200 focus:ring-[#c8566b]/20 focus:border-[#c8566b]'" />
                  <p v-if="form.errors.first_name" class="mt-1 text-xs text-red-500">{{ form.errors.first_name }}</p>
                </div>
                <!-- Last Name -->
                <div>
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Last Name <span class="text-[#c8566b]">*</span></label>
                  <input v-model="form.last_name" type="text" required
                         placeholder="Smith"
                         class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                         :class="form.errors.last_name ? 'border-red-400 focus:ring-red-200' : 'border-rose-200 focus:ring-[#c8566b]/20 focus:border-[#c8566b]'" />
                  <p v-if="form.errors.last_name" class="mt-1 text-xs text-red-500">{{ form.errors.last_name }}</p>
                </div>
                <!-- Email -->
                <div class="md:col-span-2">
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Email Address <span class="text-[#c8566b]">*</span></label>
                  <input v-model="form.email" type="email" required
                         placeholder="jane@example.com"
                         class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                         :class="form.errors.email ? 'border-red-400 focus:ring-red-200' : 'border-rose-200 focus:ring-[#c8566b]/20 focus:border-[#c8566b]'" />
                  <p v-if="form.errors.email" class="mt-1 text-xs text-red-500">{{ form.errors.email }}</p>
                </div>
                <!-- Phone -->
                <div class="md:col-span-2">
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Phone <span class="text-gray-400 font-normal normal-case">(optional)</span></label>
                  <input v-model="form.phone" type="tel"
                         placeholder="+44 7700 000000"
                         class="w-full px-4 py-2.5 rounded-xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200" />
                </div>
              </div>
            </div>

            <!-- ── Shipping Address ─────────────── -->
            <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden">
              <div class="flex items-center gap-3 px-6 py-4 border-b border-rose-100 bg-[#fdf7f8]">
                <div class="w-8 h-8 rounded-full bg-[#c8566b] text-white flex items-center justify-center text-sm font-bold">2</div>
                <h2 class="font-bold text-gray-800">Shipping Address</h2>
              </div>
              <div class="p-6 space-y-4">
                <!-- Address Line 1 -->
                <div>
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Address Line 1 <span class="text-[#c8566b]">*</span></label>
                  <input v-model="form.address_line_1" type="text" required
                         placeholder="123 Doggo Street"
                         class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                         :class="form.errors.address_line_1 ? 'border-red-400 focus:ring-red-200' : 'border-rose-200 focus:ring-[#c8566b]/20 focus:border-[#c8566b]'" />
                </div>
                <!-- Address Line 2 -->
                <div>
                  <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Address Line 2 <span class="text-gray-400 font-normal normal-case">(optional)</span></label>
                  <input v-model="form.address_line_2" type="text"
                         placeholder="Flat, apartment, suite, etc."
                         class="w-full px-4 py-2.5 rounded-xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200" />
                </div>
                <!-- City + State -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">City <span class="text-[#c8566b]">*</span></label>
                    <input v-model="form.city" type="text" required
                           placeholder="London"
                           class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                           :class="form.errors.city ? 'border-red-400 focus:ring-red-200' : 'border-rose-200 focus:ring-[#c8566b]/20 focus:border-[#c8566b]'" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">State / County</label>
                    <input v-model="form.state" type="text"
                           placeholder="Greater London"
                           class="w-full px-4 py-2.5 rounded-xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] transition-all duration-200" />
                  </div>
                </div>
                <!-- Postcode + Country -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Postal Code <span class="text-[#c8566b]">*</span></label>
                    <input v-model="form.postal_code" type="text" required
                           placeholder="SW1A 1AA"
                           class="w-full px-4 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 transition-all duration-200"
                           :class="form.errors.postal_code ? 'border-red-400 focus:ring-red-200' : 'border-rose-200 focus:ring-[#c8566b]/20 focus:border-[#c8566b]'" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wide mb-1.5">Country <span class="text-[#c8566b]">*</span></label>
                    <select v-model="form.country" required
                            class="w-full px-4 py-2.5 rounded-xl border border-rose-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b] bg-white transition-all duration-200">
                      <option value="GB">🇬🇧 United Kingdom</option>
                      <option value="US">🇺🇸 United States</option>
                      <option value="CA">🇨🇦 Canada</option>
                      <option value="IE">🇮🇪 Ireland</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- ── Payment Method ─────────────────── -->
            <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden">
              <div class="flex items-center gap-3 px-6 py-4 border-b border-rose-100 bg-[#fdf7f8]">
                <div class="w-8 h-8 rounded-full bg-[#c8566b] text-white flex items-center justify-center text-sm font-bold">3</div>
                <h2 class="font-bold text-gray-800">Payment Method</h2>
              </div>
              <div class="p-6 space-y-3">

                <!-- Card -->
                <label
                  class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition-all duration-200"
                  :class="form.payment_method === 'stripe' ? 'border-[#c8566b] bg-rose-50/50' : 'border-rose-100 hover:border-rose-200'"
                >
                  <input v-model="form.payment_method" type="radio" value="stripe" class="accent-[#c8566b] w-4 h-4 shrink-0" />
                  <div class="flex-1">
                    <p class="font-semibold text-gray-800 text-sm">Credit / Debit Card</p>
                    <p class="text-xs text-gray-400 mt-0.5">Pay securely with Stripe</p>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="bg-[#1a1f71] text-white text-[9px] font-bold px-2 py-1 rounded">VISA</div>
                    <div class="bg-gradient-to-r from-red-500 to-amber-400 text-white text-[9px] font-bold px-2 py-1 rounded">MC</div>
                    <div class="bg-[#006fcf] text-white text-[9px] font-bold px-2 py-1 rounded">AMEX</div>
                  </div>
                </label>

                <!-- COD -->
                <label
                  class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition-all duration-200"
                  :class="form.payment_method === 'cod' ? 'border-[#c8566b] bg-rose-50/50' : 'border-rose-100 hover:border-rose-200'"
                >
                  <input v-model="form.payment_method" type="radio" value="cod" class="accent-[#c8566b] w-4 h-4 shrink-0" />
                  <div class="flex-1">
                    <p class="font-semibold text-gray-800 text-sm">Cash on Delivery</p>
                    <p class="text-xs text-gray-400 mt-0.5">Pay when your toys arrive 🐾</p>
                  </div>
                  <svg class="w-7 h-7 text-[#c8566b]/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                </label>

                <!-- Security badges -->
                <div class="flex items-center justify-center gap-4 pt-2 text-gray-400">
                  <div class="flex items-center gap-1.5 text-xs">
                    <svg class="w-3.5 h-3.5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span>SSL Secured</span>
                  </div>
                  <div class="flex items-center gap-1.5 text-xs">
                    <svg class="w-3.5 h-3.5 text-[#c8566b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>Safe Checkout</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Submit -->
            <button
              type="submit"
              :disabled="form.processing || !cartItems || cartItems.length === 0"
              class="w-full flex items-center justify-center gap-3 bg-[#c8566b] disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed text-white font-bold py-4 rounded-2xl hover:bg-[#b04860] hover:shadow-xl hover:shadow-rose-200 active:scale-[0.99] transition-all duration-200 text-base"
            >
              <svg v-if="form.processing" class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
              </svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
              </svg>
              {{ form.processing ? 'Placing Order…' : 'Place Order' }}
            </button>

          </form>
        </div>

        <!-- ══ RIGHT: Order Summary ════════════════════════ -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-2xl border border-rose-100 shadow-sm sticky top-24 overflow-hidden">

            <!-- Header -->
            <div class="px-6 py-4 border-b border-rose-100 bg-[#fdf7f8]">
              <h2 class="font-bold text-gray-800">Order Summary</h2>
              <p class="text-xs text-gray-400 mt-0.5">{{ cartItems.length }} item{{ cartItems.length !== 1 ? 's' : '' }}</p>
            </div>

            <!-- Items list -->
            <div class="p-6 space-y-4 max-h-64 overflow-y-auto">
              <div v-for="item in cartItems" :key="item.id" class="flex items-center gap-3">
                <!-- Image -->
                <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#fdf1f3] shrink-0">
                  <img
                    v-if="item.product?.images?.length > 0"
                    :src="getImageUrl(item.product.images[0].image_path)"
                    :alt="item.product?.name"
                    class="w-full h-full object-cover"
                  />
                  <div v-else class="w-full h-full flex items-center justify-center text-2xl">🐾</div>
                </div>
                <!-- Details -->
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-semibold text-gray-800 truncate">{{ item.product?.name }}</p>
                  <p class="text-xs text-gray-400">Qty: {{ item.quantity }}</p>
                </div>
                <!-- Price -->
                <span class="text-sm font-bold text-[#c8566b] shrink-0">
                  £{{ ((item.product?.price || 0) * item.quantity).toFixed(2) }}
                </span>
              </div>
            </div>

            <!-- Coupon -->
            <div class="px-6 pb-4">
              <div class="flex gap-2">
                <input type="text" placeholder="Coupon code"
                       class="flex-1 px-3 py-2 rounded-xl border border-rose-200 text-xs focus:outline-none focus:ring-2 focus:ring-[#c8566b]/20 focus:border-[#c8566b]" />
                <button class="px-4 py-2 text-xs font-semibold text-[#c8566b] border border-rose-200 rounded-xl hover:bg-rose-50 transition-colors">Apply</button>
              </div>
            </div>

            <!-- Totals -->
            <div class="border-t border-rose-100 px-6 py-4 space-y-2.5">
              <div class="flex justify-between text-sm text-gray-500">
                <span>Subtotal</span>
                <span class="font-medium text-gray-700">£{{ subtotal.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between text-sm text-gray-500">
                <span>Shipping</span>
                <span :class="shipping === 0 ? 'text-green-500 font-semibold' : 'font-medium text-gray-700'">
                  {{ shipping === 0 ? 'FREE 🎉' : '£' + shipping.toFixed(2) }}
                </span>
              </div>
              <div class="flex justify-between text-sm text-gray-500">
                <span>VAT (20%)</span>
                <span class="font-medium text-gray-700">£{{ tax.toFixed(2) }}</span>
              </div>
              <div class="border-t border-rose-100 pt-3 flex justify-between">
                <span class="font-bold text-gray-800">Total</span>
                <span class="font-extrabold text-[#c8566b] text-lg">£{{ total.toFixed(2) }}</span>
              </div>
            </div>

            <!-- Free shipping nudge -->
            <div v-if="subtotal > 0 && subtotal < 50" class="mx-6 mb-6 p-3 bg-[#fdf1f3] rounded-xl border border-rose-100">
              <p class="text-xs text-[#c8566b] font-medium text-center">
                🚚 Add <strong>£{{ (50 - subtotal).toFixed(2) }}</strong> more for free shipping!
              </p>
              <div class="mt-2 h-1.5 bg-rose-100 rounded-full overflow-hidden">
                <div class="h-full bg-[#c8566b] rounded-full transition-all duration-500"
                     :style="{ width: Math.min((subtotal / 50) * 100, 100) + '%' }"></div>
              </div>
            </div>

            <!-- Guarantees -->
            <div class="border-t border-rose-100 px-6 py-4 space-y-2">
              <div v-for="g in guarantees" :key="g.text" class="flex items-center gap-2 text-xs text-gray-500">
                <span class="text-[#c8566b]" v-html="g.icon"></span>
                <span>{{ g.text }}</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer from '@/components/customer/Footer.vue'

// ── Props ──────────────────────────────────────
const props = defineProps<{
  cartItems: any[]
  stripeKey?: string
}>()

// ── Form ───────────────────────────────────────
const form = useForm({
  first_name:     '',
  last_name:      '',
  email:          '',
  phone:          '',
  address_line_1: '',
  address_line_2: '',
  city:           '',
  state:          '',
  postal_code:    '',
  country:        'GB',
  payment_method: 'stripe',
})

// ── Totals ─────────────────────────────────────
const subtotal = computed(() =>
  (props.cartItems ?? []).reduce((sum, item) => sum + (item.product?.price || 0) * item.quantity, 0)
)
const shipping = computed(() => subtotal.value >= 50 ? 0 : 4.99)
const tax      = computed(() => subtotal.value * 0.20)
const total    = computed(() => subtotal.value + shipping.value + tax.value)

// ── Submit ─────────────────────────────────────
const submitOrder = () => {
  form.post(route('checkout.store'), { preserveScroll: true })
}

const getImageUrl = (path: string) => `/storage/${path}`

// ── Static data ────────────────────────────────
const steps = ['Contact', 'Shipping', 'Payment', 'Confirm']

const guarantees = [
  { icon: '🔒', text: 'SSL encrypted & secure checkout' },
  { icon: '🔄', text: '30-day hassle-free returns' },
  { icon: '🚚', text: 'Free UK shipping on orders over £50' },
  { icon: '🐾', text: 'Paw-approved quality guarantee' },
]
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600;700&display=swap');
</style>