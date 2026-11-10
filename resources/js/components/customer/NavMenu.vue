<script lang="ts" setup>
import { ref, computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import Logo from './Logo.vue'
import { Search, User, ShoppingCart, X, Menu, MessageSquare, LogOut, LayoutDashboard } from 'lucide-vue-next'
import { useCartStore } from '@/stores/cart'

const page = usePage()
const authUser = computed(() => (page.props.auth as any)?.user)

const cart = useCartStore()
cart.getItems()

const showCartDropdown = ref(false)
const showUserDropdown = ref(false)
const mobileMenuOpen = ref(false)

const navItems = [
  { name: 'Home',     href: '/' },
  { name: 'Shop',     href: '/products' },
  { name: 'About Us', href: '/about' },
  { name: 'Contact',  href: '/contact' },
]

const logout = () => {
  router.post(route('logout'))
}
</script>

<template>
  <nav class="fixed top-0 w-full z-50 bg-white shadow-sm border-b border-rose-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">

        <!-- Logo -->
        <Logo />

        <!-- Desktop Nav Links -->
        <div class="hidden md:flex items-center gap-8">
          <Link
            v-for="item in navItems"
            :key="item.name"
            :href="item.href"
            class="text-sm font-medium text-gray-600 hover:text-[#c8566b] transition-colors duration-200 relative group"
          >
            {{ item.name }}
            <span class="absolute -bottom-0.5 left-0 h-0.5 w-0 bg-[#c8566b] transition-all duration-200 group-hover:w-full rounded-full"></span>
          </Link>
        </div>

        <!-- Right Icons -->
        <div class="flex items-center gap-4">
          <!-- Search -->
          <button class="text-gray-500 hover:text-[#c8566b] transition-colors duration-200 hidden md:block">
            <Search class="w-5 h-5" />
          </button>

          <!-- Account dropdown -->
          <div class="relative hidden md:block">
            <button
              @click="showUserDropdown = !showUserDropdown"
              class="flex items-center gap-1.5 text-gray-500 hover:text-[#c8566b] transition-colors duration-200 py-1"
            >
              <div v-if="authUser" class="w-7 h-7 rounded-full bg-[#fdf1f3] text-[#c8566b] font-bold text-xs flex items-center justify-center border border-rose-200">
                {{ authUser.name ? authUser.name.charAt(0).toUpperCase() : 'U' }}
              </div>
              <User v-else class="w-5 h-5" />
            </button>

            <!-- User Dropdown Menu -->
            <Transition name="fade-down">
              <div
                v-if="showUserDropdown"
                class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl border border-rose-100 z-50 p-2 py-3"
              >
                <!-- Logged in state -->
                <div v-if="authUser">
                  <div class="px-3 pb-2 mb-2 border-b border-gray-100">
                    <p class="text-xs font-bold text-gray-800 truncate">{{ authUser.name }}</p>
                    <p class="text-[11px] text-gray-400 truncate">{{ authUser.email }}</p>
                  </div>

                  <Link
                    href="/contact/messages"
                    @click="showUserDropdown = false"
                    class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-[#fdf1f3] hover:text-[#c8566b] rounded-xl transition-colors"
                  >
                    <MessageSquare class="w-4 h-4 text-[#c8566b]" />
                    <span>My Messages</span>
                  </Link>

                  <Link
                    v-if="authUser.role === 'admin'"
                    href="/admin/dashboard"
                    @click="showUserDropdown = false"
                    class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-[#fdf1f3] hover:text-[#c8566b] rounded-xl transition-colors"
                  >
                    <LayoutDashboard class="w-4 h-4 text-purple-600" />
                    <span>Admin Dashboard</span>
                  </Link>

                  <div class="pt-2 mt-2 border-t border-gray-100">
                    <button
                      @click="logout(); showUserDropdown = false"
                      class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50 rounded-xl transition-colors text-left"
                    >
                      <LogOut class="w-4 h-4" />
                      <span>Log Out</span>
                    </button>
                  </div>
                </div>

                <!-- Guest state -->
                <div v-else>
                  <Link
                    href="/login"
                    @click="showUserDropdown = false"
                    class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-[#fdf1f3] hover:text-[#c8566b] rounded-xl transition-colors"
                  >
                    <User class="w-4 h-4 text-[#c8566b]" />
                    <span>Sign In / Register</span>
                  </Link>
                  <Link
                    href="/contact/track"
                    @click="showUserDropdown = false"
                    class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-[#fdf1f3] hover:text-[#c8566b] rounded-xl transition-colors"
                  >
                    <MessageSquare class="w-4 h-4 text-[#c8566b]" />
                    <span>Track Message Reply</span>
                  </Link>
                </div>
              </div>
            </Transition>
          </div>

          <!-- Cart -->
          <div class="relative">
            <button
              @click="showCartDropdown = !showCartDropdown"
              class="relative text-gray-500 hover:text-[#c8566b] transition-colors duration-200"
              id="cart-btn"
            >
              <ShoppingCart class="w-5 h-5" />
              <span
                v-if="cart.itemCount > 0"
                class="absolute -top-2 -right-2 bg-[#c8566b] text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold"
              >
                {{ cart.itemCount }}
              </span>
            </button>

            <!-- Cart Dropdown -->
            <Transition name="fade-down">
              <div v-if="showCartDropdown" class="absolute right-0 mt-3 w-72 bg-white rounded-2xl shadow-2xl border border-rose-100 z-50 p-4">
                <div class="flex items-center justify-between mb-3">
                  <h3 class="font-semibold text-gray-800">Your Cart</h3>
                  <button @click="showCartDropdown = false" class="text-gray-400 hover:text-gray-600">
                    <X class="w-4 h-4" />
                  </button>
                </div>

                <div v-if="cart.itemCount > 0">
                  <div v-for="item in cart.items" :key="item.id" class="flex items-center gap-3 py-2 border-b border-gray-100 last:border-0">
                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-medium text-gray-800 truncate">{{ item.name }}</p>
                      <p class="text-xs text-gray-500">£{{ item.price }} × {{ item.quantity }}</p>
                    </div>
                    <div class="flex items-center gap-1">
                      <span class="text-sm font-semibold text-[#c8566b]">£{{ (item.price * item.quantity).toFixed(2) }}</span>
                      <button @click="cart.removeItem(item.id)" class="ml-2 text-gray-300 hover:text-red-500 transition-colors">
                        <X class="w-3.5 h-3.5" />
                      </button>
                    </div>
                  </div>
                  <div class="mt-3 flex items-center justify-between">
                    <span class="font-bold text-gray-800">Total: <span class="text-[#c8566b]">£{{ cart.totalPrice }}</span></span>
                  </div>
                  <div class="mt-3 flex flex-col gap-2">
                    <Link href="/cart" class="w-full text-center bg-[#f4d0d7] text-[#c8566b] font-semibold py-2 rounded-full hover:bg-[#f0bcc6] transition-colors text-sm">
                      View Cart
                    </Link>
                    <Link href="/checkout" class="w-full text-center bg-[#c8566b] text-white font-semibold py-2 rounded-full hover:bg-[#b04860] transition-colors text-sm">
                      Checkout
                    </Link>
                  </div>
                </div>
                <div v-else class="py-6 text-center">
                  <ShoppingCart class="w-10 h-10 text-gray-200 mx-auto mb-2" />
                  <p class="text-sm text-gray-400">Your cart is empty</p>
                </div>
              </div>
            </Transition>
          </div>

          <!-- Mobile Hamburger -->
          <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-500 hover:text-[#c8566b]">
            <Menu v-if="!mobileMenuOpen" class="w-6 h-6" />
            <X v-else class="w-6 h-6" />
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Menu -->
    <Transition name="slide-down">
      <div v-if="mobileMenuOpen" class="md:hidden bg-white border-t border-rose-100 shadow-lg">
        <div class="px-4 py-4 flex flex-col gap-3">
          <Link
            v-for="item in navItems"
            :key="item.name"
            :href="item.href"
            class="text-sm font-medium text-gray-600 hover:text-[#c8566b] py-1.5 transition-colors"
            @click="mobileMenuOpen = false"
          >
            {{ item.name }}
          </Link>
          <div v-if="authUser" class="pt-2 border-t border-rose-100 flex flex-col gap-2">
            <Link
              href="/contact/messages"
              class="flex items-center gap-2 text-sm font-medium text-gray-700 py-1.5 hover:text-[#c8566b]"
              @click="mobileMenuOpen = false"
            >
              <MessageSquare class="w-4 h-4 text-[#c8566b]" />
              My Messages
            </Link>
            <Link
              v-if="authUser.role === 'admin'"
              href="/admin/dashboard"
              class="flex items-center gap-2 text-sm font-medium text-purple-600 py-1.5"
              @click="mobileMenuOpen = false"
            >
              <LayoutDashboard class="w-4 h-4" />
              Admin Dashboard
            </Link>
            <button
              @click="logout(); mobileMenuOpen = false"
              class="flex items-center gap-2 text-sm font-medium text-red-500 py-1.5 text-left"
            >
              <LogOut class="w-4 h-4" />
              Sign Out
            </button>
          </div>
          <div v-else class="pt-2 border-t border-rose-100 flex flex-col gap-2">
            <Link
              href="/login"
              class="text-center bg-[#c8566b] text-white font-semibold py-2 rounded-full text-sm"
              @click="mobileMenuOpen = false"
            >
              Sign In
            </Link>
            <Link
              href="/contact/track"
              class="text-center border border-rose-200 text-[#c8566b] font-medium py-2 rounded-full text-sm hover:bg-rose-50"
              @click="mobileMenuOpen = false"
            >
              Track Message Reply
            </Link>
          </div>
        </div>
      </div>
    </Transition>
  </nav>
</template>

<style scoped>
.fade-down-enter-active,
.fade-down-leave-active {
  transition: all 0.2s ease;
}
.fade-down-enter-from,
.fade-down-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.25s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>