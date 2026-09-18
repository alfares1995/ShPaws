<template>
  <div class="min-h-screen bg-[#fdf7f8] font-sans">
    <NavMenu />

    <!-- ═══════════════════════════════════════════
         HERO SECTION
    ═══════════════════════════════════════════ -->
    <section class="relative pt-16 overflow-hidden bg-[#fdf1f3]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center min-h-[560px]">

          <!-- Left Text -->
          <div class="flex-1 py-16 lg:py-0 z-10">
            <p class="text-xs font-semibold tracking-[0.25em] uppercase text-[#c8566b]/70 mb-4">
              Play &nbsp;•&nbsp; Chew &nbsp;•&nbsp; Be Happy
            </p>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-800 leading-tight mb-5" style="font-family:'Playfair Display',serif;">
              More Than Just<br />
              <span class="text-[#c8566b]">Dog Toys</span>
            </h1>
            <p class="text-gray-500 text-base leading-relaxed max-w-md mb-8">
              At PawJoy, we believe every dog deserves the best. Our carefully selected toys bring joy, keep them active and help build a stronger bond — one playtime at a time.
            </p>
            <a href="/products"
               class="inline-flex items-center gap-2 bg-[#c8566b] hover:bg-[#b04860] text-white font-semibold px-7 py-3.5 rounded-full transition-all duration-300 hover:shadow-lg hover:shadow-[#c8566b]/30 hover:-translate-y-0.5 text-sm">
              Shop Our Toys
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
              </svg>
            </a>
          </div>

          <!-- Right Hero Image -->
          <div class="flex-1 relative flex items-end justify-center lg:justify-end pt-8 lg:pt-0">
            <!-- Decorative script text -->
            <div class="absolute top-12 right-4 lg:right-8 text-right hidden sm:block" aria-hidden="true">
              <p class="text-[#c8566b]/40 text-lg leading-tight" style="font-family:'Dancing Script',cursive; font-size:1.4rem;">
                Happy Dogs<br/>Live Brighter<br/>Lives
              </p>
              <div class="mt-1 text-[#c8566b]/30 text-xl">♡</div>
            </div>

            <img
              src="/images/hero_dog.png"
              alt="Happy dog with toy"
              class="w-full max-w-md lg:max-w-lg object-contain drop-shadow-xl"
            />
          </div>
        </div>
      </div>

      <!-- Soft blob bg decoration -->
      <div class="absolute -top-20 -right-20 w-96 h-96 bg-rose-200/30 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
      <div class="absolute -bottom-10 left-10 w-64 h-64 bg-pink-100/50 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
    </section>

    <!-- ═══════════════════════════════════════════
         SHOP BY CATEGORY
    ═══════════════════════════════════════════ -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
      <div class="max-w-7xl mx-auto">
        <!-- Section header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-3 mb-3">
            <span class="h-px w-12 bg-[#e8b4be]"></span>
            <h2 class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]">Shop by Category</h2>
            <span class="h-px w-12 bg-[#e8b4be]"></span>
          </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
          <div
            v-for="cat in categories"
            :key="cat.name"
            class="group bg-[#fdf7f8] rounded-2xl p-5 border border-rose-100 hover:border-[#c8566b]/30 hover:shadow-lg hover:shadow-rose-100 transition-all duration-300 cursor-pointer hover:-translate-y-1 flex flex-col items-center text-center"
          >
            <div class="w-full aspect-square rounded-xl overflow-hidden mb-4 bg-[#f9edef]">
              <img :src="cat.image" :alt="cat.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            </div>
            <h3 class="font-bold text-gray-800 text-sm mb-1">{{ cat.name }}</h3>
            <p class="text-gray-400 text-xs leading-snug mb-3">{{ cat.desc }}</p>
            <span class="inline-flex items-center gap-1 text-[#c8566b] text-xs font-medium group-hover:gap-2 transition-all duration-200">
              Shop
              <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
              </svg>
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         WHY CHOOSE PAWJOY
    ═══════════════════════════════════════════ -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#fdf1f3]">
      <div class="max-w-7xl mx-auto">
        <!-- Section header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-3 mb-3">
            <span class="h-px w-12 bg-[#e8b4be]"></span>
            <h2 class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]">Why Choose PawJoy?</h2>
            <span class="h-px w-12 bg-[#e8b4be]"></span>
          </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <div
            v-for="feat in whyUs"
            :key="feat.title"
            class="flex flex-col items-center text-center group"
          >
            <div class="w-14 h-14 rounded-full bg-[#f4d0d7] flex items-center justify-center mb-4 group-hover:bg-[#c8566b] transition-colors duration-300 group-hover:shadow-lg group-hover:shadow-rose-200">
              <span class="text-[#c8566b] group-hover:text-white transition-colors duration-300" v-html="feat.icon"></span>
            </div>
            <h3 class="font-bold text-gray-800 text-sm mb-1.5">{{ feat.title }}</h3>
            <p class="text-gray-400 text-xs leading-snug">{{ feat.desc }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         FEATURED PRODUCTS
    ═══════════════════════════════════════════ -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-white">
      <div class="max-w-7xl mx-auto">

        <!-- Section header -->
        <div class="text-center mb-12">
          <div class="flex items-center justify-center gap-3 mb-3">
            <span class="h-px w-12 bg-[#e8b4be]"></span>
            <h2 class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]">Featured Products</h2>
            <span class="h-px w-12 bg-[#e8b4be]"></span>
          </div>
        </div>

        <!-- Notifications -->
        <Transition name="fade">
          <div v-if="cart.isLoading" class="fixed top-20 right-4 bg-white border border-rose-200 rounded-xl p-3 shadow-lg z-50 flex items-center gap-2">
            <div class="animate-spin rounded-full h-4 w-4 border-2 border-[#c8566b] border-t-transparent"></div>
            <span class="text-sm text-gray-600">{{ loadingMessage }}</span>
          </div>
        </Transition>

        <Transition name="fade">
          <div v-if="showSuccessMessage" class="fixed top-20 right-4 bg-[#c8566b] text-white rounded-xl p-3 shadow-lg z-50 flex items-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="text-sm">{{ successMessage }}</span>
            <button @click="showSuccessMessage = false" class="ml-2 opacity-70 hover:opacity-100">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </Transition>

        <!-- Products Grid — real products OR fallback static demos -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
          <!-- Dynamic (real DB products) -->
          <template v-if="props.featuredProducts && props.featuredProducts.length > 0">
            <div
              v-for="product in props.featuredProducts"
              :key="product.id"
              class="group bg-[#fdf7f8] rounded-2xl overflow-hidden border border-rose-100 hover:border-[#c8566b]/30 hover:shadow-xl hover:shadow-rose-100 transition-all duration-300 hover:-translate-y-1"
            >
              <!-- Image -->
              <div class="aspect-square bg-[#f9edef] overflow-hidden">
                <img
                  v-if="product.images?.length > 0 && product.images[0]?.image_path"
                  :src="getImageUrl(product.images[0].image_path)"
                  :alt="product.images[0].alt_text || product.name"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                />
                <div v-else class="w-full h-full flex items-center justify-center text-5xl">🐾</div>
              </div>

              <!-- Info -->
              <div class="p-4">
                <h3 class="font-semibold text-gray-800 text-sm mb-1 truncate">{{ product.name }}</h3>

                <!-- Stars -->
                <div class="flex gap-0.5 mb-2">
                  <svg v-for="i in 5" :key="i" class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                </div>

                <!-- Price + Stock -->
                <div class="flex items-center justify-between mb-3">
                  <div>
                    <span class="text-[#c8566b] font-bold text-base">£{{ formatPrice(product.price) }}</span>
                    <span v-if="product.compare_price && product.compare_price > product.price"
                          class="ml-1.5 text-gray-400 line-through text-xs">
                      £{{ formatPrice(product.compare_price) }}
                    </span>
                  </div>
                  <span v-if="product.stock_quantity === 0" class="text-xs text-red-400 font-medium">Out of stock</span>
                </div>

                <!-- Add to Cart -->
                <button
                  @click="addToCart(product)"
                  :disabled="isAddingToCart[product.id] || product.stock_quantity === 0"
                  class="w-full flex items-center justify-center gap-2 bg-[#c8566b] disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-xs font-semibold py-2.5 rounded-full hover:bg-[#b04860] hover:shadow-md hover:shadow-rose-200 transition-all duration-200"
                >
                  <span v-if="isAddingToCart[product.id]" class="animate-spin rounded-full h-3.5 w-3.5 border-2 border-white border-t-transparent"></span>
                  <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                  <span v-if="product.stock_quantity === 0">Out of Stock</span>
                  <span v-else>Add to Cart</span>
                </button>
              </div>
            </div>
          </template>

          <!-- Fallback static demo products if no DB products -->
          <template v-else>
            <div
              v-for="demo in demoProducts"
              :key="demo.name"
              class="group bg-[#fdf7f8] rounded-2xl overflow-hidden border border-rose-100 hover:border-[#c8566b]/30 hover:shadow-xl hover:shadow-rose-100 transition-all duration-300 hover:-translate-y-1"
            >
              <div class="aspect-square bg-[#f9edef] overflow-hidden">
                <img :src="demo.image" :alt="demo.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              </div>
              <div class="p-4">
                <h3 class="font-semibold text-gray-800 text-sm mb-1">{{ demo.name }}</h3>
                <div class="flex gap-0.5 mb-2">
                  <svg v-for="i in 5" :key="i" class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                </div>
                <div class="flex items-center justify-between mb-3">
                  <span class="text-[#c8566b] font-bold text-base">£{{ demo.price }}</span>
                </div>
                <button class="w-full flex items-center justify-center gap-2 bg-[#c8566b] text-white text-xs font-semibold py-2.5 rounded-full hover:bg-[#b04860] hover:shadow-md hover:shadow-rose-200 transition-all duration-200">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                  Add to Cart
                </button>
              </div>
            </div>
          </template>
        </div>
      </div>
    </section>

    <!-- ═══════════════════════════════════════════
         OUR MISSION BANNER
    ═══════════════════════════════════════════ -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-[#fdf1f3] relative overflow-hidden">
      <!-- Decorative paws -->
      <div class="absolute left-4 bottom-4 opacity-10 text-8xl pointer-events-none select-none" aria-hidden="true">🐾</div>
      <div class="absolute right-4 top-4 opacity-10 text-7xl pointer-events-none select-none" aria-hidden="true">🐾</div>

      <div class="max-w-3xl mx-auto text-center">
        <p class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]/70 mb-4">Our Mission</p>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-5" style="font-family:'Playfair Display',serif;">
          Happier Dogs. Healthier Lives.
        </h2>
        <p class="text-gray-500 leading-relaxed text-sm max-w-xl mx-auto mb-8">
          We're passionate about providing high-quality, fun and safe toys that help dogs play, stay active, and feel loved — because they truly are family.
        </p>

        <!-- Script signature -->
        <div class="flex items-center justify-center gap-3">
          <span class="text-2xl text-[#c8566b]/70" style="font-family:'Dancing Script',cursive;">PawJoy Team</span>
          <span class="text-xl">🐾</span>
        </div>

        <!-- Decorative heart -->
        <div class="absolute right-16 bottom-8 hidden md:block" aria-hidden="true">
          <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-20">
            <path d="M40 68S8 50 8 26a16 16 0 0132 0 16 16 0 0132 0C72 50 40 68 40 68z" stroke="#c8566b" stroke-width="3" fill="none"/>
          </svg>
        </div>
      </div>
    </section>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, watch } from 'vue'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer from '@/components/customer/Footer.vue'
import { useCartStore } from '@/stores/cart'

const cart = useCartStore()

// ── Types ─────────────────────────────────────
interface Product {
  id: number
  name: string
  sku: string
  price: number
  compare_price?: number | null
  stock_quantity: number
  track_stock: boolean
  short_description: string
  description: string
  is_active: boolean
  is_featured: boolean
  is_digital: boolean
  category_ids: Array<number | string>
  images: Array<{ id: number; image_path: string; alt_text?: string }>
  attributes: Record<string, any>
  [key: string]: any
}

// ── Props ──────────────────────────────────────
const props = defineProps<{
  featuredProducts?: Product[]
  latestProducts?: Product[]
  cart?: any
  summary?: any
}>()

// ── Cart ───────────────────────────────────────
onMounted(() => {
  if (props.cart && props.summary) cart.initializeCart()
})

const isAddingToCart = reactive<Record<number, boolean>>({})
const showSuccessMessage = ref(false)
const successMessage = ref('')
const loadingMessage = ref('')

const formatPrice = (price: number): string => Number(price).toFixed(2)
const getImageUrl  = (path: string) => `/storage/${path}`

const addToCart = async (product: Product) => {
  if (!product.is_active || product.stock_quantity === 0) return
  isAddingToCart[product.id] = true
  loadingMessage.value = `Adding ${product.name}…`
  try {
    await cart.addItem({ id: product.id, name: product.name, price: product.price, quantity: 1 })
    if (!cart.lastSyncError) {
      successMessage.value = `${product.name} added to cart!`
      showSuccessMessage.value = true
      setTimeout(() => { showSuccessMessage.value = false }, 3000)
    }
  } catch {
    // error handled by cart store
  } finally {
    isAddingToCart[product.id] = false
    loadingMessage.value = ''
  }
}

watch(() => cart.isLoading, (loading) => {
  if (!loading) {
    Object.keys(isAddingToCart).forEach(k => { isAddingToCart[+k] = false })
    loadingMessage.value = ''
  }
})

// ── Static data ───────────────────────────────
const categories = [
  { name: 'Plush Toys',       desc: 'Soft, cuddly and perfect for gentle play.',   image: '/images/toy_plush.png',      href: '/products' },
  { name: 'Rope Toys',        desc: 'Great for chewing, tugging and dental health.',image: '/images/toy_rope.png',       href: '/products' },
  { name: 'Treat Toys',       desc: "Keep their mind active and reward their curiosity.", image: '/images/toy_treat_ball.png', href: '/products' },
  { name: 'Durable Chew Toys',desc: 'Built for strong jaws and endless fun.',      image: '/images/toy_chew_bone.png',  href: '/products' },
]

const whyUs = [
  {
    title: 'Premium Quality',
    desc:  'Safe, durable and pet-approved materials.',
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>`,
  },
  {
    title: 'Happier Dogs',
    desc:  'Keeps your dog active, healthy and entertained.',
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg>`,
  },
  {
    title: 'Fast UK Shipping',
    desc:  'Get your favourite toys delivered to your door.',
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>`,
  },
  {
    title: 'Trusted by Dog Owners',
    desc:  'Thousands of happy tails and growing every day.',
    icon:  `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>`,
  },
]

const demoProducts = [
  { name: 'Buddy the Bear Plush', price: '12.99', image: '/images/toy_plush.png' },
  { name: 'Rope Tug Toy',         price: '9.99',  image: '/images/toy_rope.png' },
  { name: 'Treat Ball',           price: '10.99', image: '/images/toy_treat_ball.png' },
  { name: 'Rubber Chew Bone',     price: '8.99',  image: '/images/toy_chew_bone.png' },
]
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Dancing+Script:wght@600&display=swap');

.fade-enter-active,
.fade-leave-active { transition: opacity 0.3s ease, transform 0.3s ease; }
.fade-enter-from,
.fade-leave-to { opacity: 0; transform: translateY(-6px); }
</style>