<template>
  <div class="min-h-screen bg-[#fdf7f8]" style="font-family:'Inter',sans-serif;">
    <NavMenu />

    <!-- ═══════════════════════════════════════
         HERO BANNER
    ═══════════════════════════════════════ -->
    <section class="relative pt-16 overflow-hidden bg-[#fdf1f3]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center min-h-[340px]">

          <!-- Left text -->
          <div class="flex-1 py-12 lg:py-0 z-10">
            <p class="text-xs font-semibold tracking-[0.25em] uppercase text-[#c8566b]/70 mb-3">
              Play &nbsp;•&nbsp; Chew &nbsp;•&nbsp; Be Happy
            </p>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-800 leading-tight mb-4"
                style="font-family:'Playfair Display',serif;">
              Our Dog Toys
            </h1>
            <p class="text-gray-500 text-sm leading-relaxed max-w-sm mb-6">
              Discover the perfect toys for every pup. From chew toys to interactive play, we have something to keep tails wagging and minds engaged.
            </p>
            <div class="flex items-center gap-2 text-[#c8566b]">
              <!-- Paw icon -->
              <svg class="w-5 h-5" viewBox="0 0 40 40" fill="currentColor">
                <ellipse cx="13" cy="10" rx="4" ry="5.5"/>
                <ellipse cx="27" cy="10" rx="4" ry="5.5"/>
                <ellipse cx="7"  cy="20" rx="3.5" ry="4.5"/>
                <ellipse cx="33" cy="20" rx="3.5" ry="4.5"/>
                <path d="M20 38C12 38 6 31 6 24C6 18 12 14 20 14C28 14 34 18 34 24C34 31 28 38 20 38Z"/>
              </svg>
              <span class="text-base" style="font-family:'Dancing Script',cursive; font-size:1.2rem;">
                Happy Dogs, Happier Lives &nbsp;♡
              </span>
            </div>
          </div>

          <!-- Right hero image -->
          <div class="flex-1 relative flex items-end justify-center lg:justify-end">
            <!-- Decorative script -->
            <div class="absolute top-8 right-4 lg:right-0 hidden sm:block" aria-hidden="true">
              <p class="text-[#c8566b]/35 leading-tight text-right"
                 style="font-family:'Dancing Script',cursive; font-size:1.3rem;">
                Play<br/>Explore<br/>Be Happy
              </p>
              <div class="text-right text-[#c8566b]/25 text-lg">♡</div>
            </div>
            <img
              src="/images/products_hero_dog.png"
              alt="Dog with toys"
              class="w-full max-w-sm lg:max-w-md object-contain drop-shadow-lg"
            />
          </div>
        </div>
      </div>
      <!-- Blob decorations -->
      <div class="absolute -top-16 -right-16 w-72 h-72 bg-rose-200/30 rounded-full blur-3xl pointer-events-none"></div>
    </section>

    <!-- ═══════════════════════════════════════
         MAIN CONTENT: SIDEBAR + GRID
    ═══════════════════════════════════════ -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="flex flex-col lg:flex-row gap-8">

        <!-- ── SIDEBAR ──────────────────────── -->
        <aside class="w-full lg:w-56 shrink-0 space-y-8">

          <!-- Categories -->
          <div>
            <h3 class="text-xs font-bold tracking-[0.2em] uppercase text-gray-700 mb-4">Categories</h3>
            <ul class="space-y-2">
              <li>
                <button
                  @click="setCategory(null)"
                  class="flex items-center gap-2 w-full text-left text-sm transition-colors duration-150"
                  :class="filters.category == null ? 'text-[#c8566b] font-semibold' : 'text-gray-500 hover:text-[#c8566b]'"
                >
                  <span class="w-4 h-4 rounded-full border-2 flex-shrink-0"
                        :class="filters.category == null ? 'border-[#c8566b] bg-[#c8566b]' : 'border-gray-300'"></span>
                  All Products
                </button>
              </li>
              <li v-for="cat in props.categories" :key="cat.id">
                <button
                  @click="setCategory(cat.id)"
                  class="flex items-center gap-2 w-full text-left text-sm transition-colors duration-150"
                  :class="filters.category == cat.id ? 'text-[#c8566b] font-semibold' : 'text-gray-500 hover:text-[#c8566b]'"
                >
                  <span class="w-4 h-4 rounded-full border-2 flex-shrink-0"
                        :class="filters.category == cat.id ? 'border-[#c8566b] bg-[#c8566b]' : 'border-gray-300'"></span>
                  {{ cat.name }}
                  <span class="ml-auto text-xs text-gray-400">({{ cat.products_count ?? 0 }})</span>
                </button>
              </li>
            </ul>
          </div>

          <!-- Price Range -->
          <div>
            <h3 class="text-xs font-bold tracking-[0.2em] uppercase text-gray-700 mb-4">Price Range</h3>
            <input
              type="range"
              min="0"
              max="100"
              step="5"
              v-model="priceMax"
              @change="applyPriceFilter"
              class="w-full accent-[#c8566b] cursor-pointer"
            />
            <p class="text-sm text-gray-600 mt-1">£5 – £{{ priceMax }}</p>
          </div>

          <!-- Size -->
          <div>
            <h3 class="text-xs font-bold tracking-[0.2em] uppercase text-gray-700 mb-4">Size</h3>
            <ul class="space-y-2">
              <li v-for="sz in sizes" :key="sz">
                <label class="flex items-center gap-2 text-sm text-gray-500 cursor-pointer hover:text-[#c8566b]">
                  <input type="checkbox" class="accent-[#c8566b] rounded" /> {{ sz }}
                </label>
              </li>
            </ul>
          </div>

          <!-- Customer Rating -->
          <div>
            <h3 class="text-xs font-bold tracking-[0.2em] uppercase text-gray-700 mb-4">Customer Rating</h3>
            <ul class="space-y-2">
              <li v-for="r in [5,4,3]" :key="r">
                <button class="flex items-center gap-1 text-sm text-gray-500 hover:text-[#c8566b] transition-colors">
                  <span v-for="i in 5" :key="i">
                    <svg class="w-3.5 h-3.5 inline" :class="i <= r ? 'text-amber-400' : 'text-gray-200'" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                  </span>
                  <span class="ml-1">& Up</span>
                </button>
              </li>
            </ul>
          </div>

          <!-- Brand -->
          <div v-if="props.brands && props.brands.length">
            <h3 class="text-xs font-bold tracking-[0.2em] uppercase text-gray-700 mb-4">Brand</h3>
            <ul class="space-y-2">
              <li v-for="brand in props.brands.slice(0, 6)" :key="brand.id">
                <label class="flex items-center gap-2 text-sm text-gray-500 cursor-pointer hover:text-[#c8566b]">
                  <input
                    type="checkbox"
                    class="accent-[#c8566b] rounded"
                    :checked="filters.brands?.includes(brand.id)"
                    @change="toggleBrand(brand.id)"
                  />
                  {{ brand.name }}
                  <span class="ml-auto text-xs text-gray-400">({{ brand.products_count ?? 0 }})</span>
                </label>
              </li>
            </ul>
          </div>

          <!-- Clear Filters -->
          <button
            @click="clearFilters"
            class="w-full flex items-center justify-center gap-2 border border-rose-200 text-[#c8566b] text-sm font-medium py-2 rounded-full hover:bg-rose-50 transition-colors duration-200"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Clear Filters
          </button>
        </aside>

        <!-- ── PRODUCTS MAIN ─────────────────── -->
        <div class="flex-1 min-w-0">

          <!-- Toolbar -->
          <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <p class="text-sm text-gray-500">
              Showing
              <span class="font-semibold text-gray-700">{{ props.products?.from ?? 0 }}–{{ props.products?.to ?? 0 }}</span>
              of
              <span class="font-semibold text-gray-700">{{ props.products?.total ?? 0 }}</span>
              products
            </p>
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-500">Sort by:</span>
              <select
                v-model="filters.sort"
                @change="applySort"
                class="text-sm border border-rose-200 rounded-full px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#c8566b]/30 bg-white text-gray-700 cursor-pointer"
              >
                <option value="featured">Featured</option>
                <option value="newest">Newest</option>
                <option value="price_asc">Price: Low → High</option>
                <option value="price_desc">Price: High → Low</option>
              </select>
            </div>
          </div>

          <!-- Success toast -->
          <Transition name="fade">
            <div v-if="toastMsg" class="fixed top-20 right-4 z-50 bg-[#c8566b] text-white text-sm rounded-xl px-4 py-2.5 shadow-lg flex items-center gap-2">
              <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
              </svg>
              {{ toastMsg }}
            </div>
          </Transition>

          <!-- Product Grid -->
          <div v-if="props.products?.data?.length" class="grid grid-cols-2 md:grid-cols-3 gap-5">
            <div
              v-for="product in props.products.data"
              :key="product.id"
              class="group relative bg-white rounded-2xl overflow-hidden border border-rose-100 hover:border-[#c8566b]/30 hover:shadow-xl hover:shadow-rose-100/60 transition-all duration-300 hover:-translate-y-1"
            >
              <!-- Badge -->
              <div class="absolute top-3 left-3 z-10 flex flex-col gap-1">
                <span v-if="product.is_featured" class="bg-[#c8566b] text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">New</span>
                <span v-if="product.compare_price && product.compare_price > product.price"
                      class="bg-amber-400 text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">Sale</span>
              </div>

              <!-- Wishlist -->
              <button class="absolute top-3 right-3 z-10 w-7 h-7 rounded-full bg-white shadow flex items-center justify-center text-gray-300 hover:text-[#c8566b] transition-colors duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
              </button>

              <!-- Product Image -->
              <div class="aspect-[4/3] bg-[#fdf1f3] overflow-hidden">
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
                <p v-if="product.brand?.name" class="text-[10px] text-gray-400 uppercase tracking-widest mb-0.5">{{ product.brand.name }}</p>
                <h3 class="font-semibold text-gray-800 text-sm leading-snug mb-2 truncate">{{ product.name }}</h3>

                <!-- Stars -->
                <div class="flex gap-0.5 mb-2.5">
                  <svg v-for="i in 5" :key="i" class="w-3.5 h-3.5"
                       :class="i <= Math.round(product.average_rating ?? 4) ? 'text-amber-400' : 'text-gray-200'"
                       fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                  <span class="text-[10px] text-gray-400 ml-1">({{ product.review_count ?? 0 }})</span>
                </div>

                <!-- Price -->
                <div class="flex items-center gap-2 mb-3">
                  <span class="text-[#c8566b] font-bold text-base">£{{ formatPrice(product.price) }}</span>
                  <span v-if="product.compare_price && product.compare_price > product.price"
                        class="text-gray-400 line-through text-xs">
                    £{{ formatPrice(product.compare_price) }}
                  </span>
                </div>

                <!-- Add to Cart -->
                <button
                  @click="addToCart(product)"
                  :disabled="isAdding[product.id] || product.stock_quantity === 0"
                  class="w-full flex items-center justify-center gap-2 bg-[#c8566b] disabled:bg-gray-200 disabled:text-gray-400 disabled:cursor-not-allowed text-white text-xs font-semibold py-2.5 rounded-full hover:bg-[#b04860] hover:shadow-md hover:shadow-rose-200 active:scale-95 transition-all duration-200"
                >
                  <span v-if="isAdding[product.id]" class="animate-spin rounded-full h-3.5 w-3.5 border-2 border-white border-t-transparent"></span>
                  <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                  </svg>
                  <span>{{ product.stock_quantity === 0 ? 'Out of Stock' : 'Add to Cart' }}</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else class="py-24 text-center">
            <div class="text-7xl mb-4">🐾</div>
            <h3 class="text-lg font-semibold text-gray-700 mb-2">No products found</h3>
            <p class="text-sm text-gray-400 mb-6">Try adjusting your filters or search term.</p>
            <button @click="clearFilters" class="bg-[#c8566b] text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-[#b04860] transition-colors">
              Clear Filters
            </button>
          </div>

          <!-- ── PAGINATION ─────────────────── -->
          <div v-if="props.products?.last_page > 1" class="flex justify-center items-center gap-2 mt-10">
            <!-- Prev -->
            <Link
              v-if="props.products.prev_page_url"
              :href="props.products.prev_page_url"
              preserve-scroll
              preserve-state
              class="w-8 h-8 rounded-full border border-rose-200 flex items-center justify-center text-gray-500 hover:border-[#c8566b] hover:text-[#c8566b] transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
            </Link>
            <span v-else class="w-8 h-8 rounded-full border border-gray-100 flex items-center justify-center text-gray-300">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
            </span>

            <!-- Page numbers -->
            <template v-for="page in pageRange" :key="page">
              <span v-if="page === '...'" class="w-8 h-8 flex items-center justify-center text-gray-400 text-sm">…</span>
              <Link
                v-else
                :href="buildPageUrl(page)"
                preserve-scroll
                preserve-state
                class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-all duration-200"
                :class="page === props.products.current_page
                  ? 'bg-[#c8566b] text-white shadow-md shadow-rose-200'
                  : 'border border-rose-100 text-gray-600 hover:border-[#c8566b] hover:text-[#c8566b]'"
              >
                {{ page }}
              </Link>
            </template>

            <!-- Next -->
            <Link
              v-if="props.products.next_page_url"
              :href="props.products.next_page_url"
              preserve-scroll
              preserve-state
              class="w-8 h-8 rounded-full border border-rose-200 flex items-center justify-center text-gray-500 hover:border-[#c8566b] hover:text-[#c8566b] transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </Link>
            <span v-else class="w-8 h-8 rounded-full border border-gray-100 flex items-center justify-center text-gray-300">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════
         BOTTOM MISSION BANNER
    ═══════════════════════════════════════ -->
    <section class="py-16 px-4 sm:px-6 lg:px-8 bg-[#fdf1f3] relative overflow-hidden mt-6">
      <div class="absolute left-6 bottom-4 opacity-10 text-8xl pointer-events-none select-none" aria-hidden="true">🐾</div>
      <div class="absolute right-12 top-1/2 -translate-y-1/2 hidden md:block opacity-15 pointer-events-none" aria-hidden="true">
        <svg width="90" height="90" viewBox="0 0 80 80" fill="none">
          <path d="M40 68S8 50 8 26a16 16 0 0132 0 16 16 0 0132 0C72 50 40 68 40 68z" stroke="#c8566b" stroke-width="3"/>
        </svg>
      </div>
      <div class="max-w-xl mx-auto text-center">
        <p class="text-xs font-semibold tracking-[0.3em] uppercase text-[#c8566b]/60 mb-3">The Perfect Toy for Every Pup</p>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4" style="font-family:'Playfair Display',serif;">
          Play, Bond, Grow
        </h2>
        <div class="flex justify-center mb-4">
          <svg class="w-5 h-5 text-[#c8566b]" viewBox="0 0 40 40" fill="currentColor">
            <ellipse cx="13" cy="10" rx="4" ry="5.5"/>
            <ellipse cx="27" cy="10" rx="4" ry="5.5"/>
            <ellipse cx="7"  cy="20" rx="3.5" ry="4.5"/>
            <ellipse cx="33" cy="20" rx="3.5" ry="4.5"/>
            <path d="M20 38C12 38 6 31 6 24C6 18 12 14 20 14C28 14 34 18 34 24C34 31 28 38 20 38Z"/>
          </svg>
        </div>
        <p class="text-sm text-gray-500 leading-relaxed">
          Because every dog deserves toys that bring joy, keep them active and make their tails wag.
        </p>
      </div>
    </section>

    <Footer />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import NavMenu from '@/components/customer/NavMenu.vue'
import Footer from '@/components/customer/Footer.vue'
import { useCartStore } from '@/stores/cart'

// ── Types ─────────────────────────────────────
interface ProductImage { id: number; image_path: string; alt_text?: string }
interface Product {
  id: number; name: string; price: number; compare_price?: number | null
  stock_quantity: number; is_active: boolean; is_featured: boolean; is_digital: boolean
  short_description: string; description: string; brand?: { id: number; name: string }
  images: ProductImage[]; category_ids: (number | string)[]
  average_rating?: number; review_count?: number
  [key: string]: any
}
interface PaginatedProducts {
  data: Product[]; from: number; to: number; total: number
  current_page: number; last_page: number; per_page: number
  prev_page_url: string | null; next_page_url: string | null
  links: { url: string | null; label: string; active: boolean }[]
}
interface Category { id: number; name: string; products_count?: number }
interface Brand    { id: number; name: string; products_count?: number }

// ── Props ──────────────────────────────────────
const props = defineProps<{
  products:   PaginatedProducts
  categories: Category[]
  brands:     Brand[]
  filters:    Record<string, any>
}>()

// ── Cart ───────────────────────────────────────
const cart    = useCartStore()
const isAdding = reactive<Record<number, boolean>>({})
const toastMsg = ref('')

const addToCart = async (product: Product) => {
  if (!product.is_active || product.stock_quantity === 0) return
  isAdding[product.id] = true
  try {
    await cart.addItem({ id: product.id, name: product.name, price: product.price, quantity: 1 })
    if (!cart.lastSyncError) {
      toastMsg.value = `${product.name} added to cart!`
      setTimeout(() => { toastMsg.value = '' }, 3000)
    }
  } finally {
    isAdding[product.id] = false
  }
}

// ── Filters ────────────────────────────────────
const filters = reactive({
  category:  props.filters?.category  ?? null,
  brands:    (props.filters?.brands   ?? []) as number[],
  sort:      props.filters?.sort      ?? 'featured',
  min_price: props.filters?.min_price ?? 5,
  max_price: props.filters?.max_price ?? 100,
})
const priceMax = ref(Number(props.filters?.max_price ?? 100))

const buildQuery = () => {
  const q: Record<string, any> = {}
  if (filters.category)         q.category  = filters.category
  if (filters.brands?.length)   q.brands    = filters.brands
  if (filters.sort)             q.sort      = filters.sort
  if (priceMax.value < 100)     q.max_price = priceMax.value
  return q
}

const setCategory = (id: number | null) => {
  filters.category = id
  router.get('/products', buildQuery(), { preserveScroll: true, preserveState: true })
}

const toggleBrand = (id: number) => {
  const idx = filters.brands.indexOf(id)
  if (idx >= 0) filters.brands.splice(idx, 1)
  else          filters.brands.push(id)
  router.get('/products', buildQuery(), { preserveScroll: true, preserveState: true })
}

const applyPriceFilter = () => {
  router.get('/products', buildQuery(), { preserveScroll: true, preserveState: true })
}

const applySort = () => {
  router.get('/products', buildQuery(), { preserveScroll: true, preserveState: true })
}

const clearFilters = () => {
  filters.category = null
  filters.brands   = []
  filters.sort     = 'featured'
  priceMax.value   = 100
  router.get('/products', {}, { preserveScroll: true, preserveState: true })
}

// ── Pagination helpers ─────────────────────────
const sizes = ['Small (up to 10kg)', 'Medium (10–25kg)', 'Large (25kg+)']

const buildPageUrl = (page: number | string) => {
  const url = new URL(window.location.href)
  url.searchParams.set('page', String(page))
  return url.pathname + url.search
}

const pageRange = computed(() => {
  const current = props.products?.current_page ?? 1
  const last    = props.products?.last_page    ?? 1
  const pages: (number | string)[] = []
  for (let i = 1; i <= last; i++) {
    if (i === 1 || i === last || (i >= current - 1 && i <= current + 1)) {
      pages.push(i)
    } else if (pages[pages.length - 1] !== '...') {
      pages.push('...')
    }
  }
  return pages
})

const getImageUrl   = (path: string) => `/storage/${path}`
const formatPrice   = (price: number) => Number(price).toFixed(2)
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Dancing+Script:wght@600&family=Inter:wght@400;500;600;700&display=swap');

.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease, transform 0.3s ease; }
.fade-enter-from,  .fade-leave-to      { opacity: 0; transform: translateY(-6px); }
</style>
