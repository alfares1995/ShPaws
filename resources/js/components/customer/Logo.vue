<script lang="ts" setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <Link href="/" class="flex items-center gap-2 group">
    <!-- Paw icon -->
    <svg class="w-9 h-9" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
      <ellipse cx="13" cy="10" rx="4" ry="5.5" fill="#c8566b"/>
      <ellipse cx="27" cy="10" rx="4" ry="5.5" fill="#c8566b"/>
      <ellipse cx="7"  cy="20" rx="3.5" ry="4.5" fill="#c8566b"/>
      <ellipse cx="33" cy="20" rx="3.5" ry="4.5" fill="#c8566b"/>
      <path d="M20 38C12 38 6 31 6 24C6 18 12 14 20 14C28 14 34 18 34 24C34 31 28 38 20 38Z" fill="#c8566b"/>
    </svg>
    <div class="flex flex-col leading-tight">
      <span class="text-xl font-extrabold tracking-tight text-[#c8566b]" style="font-family:'Playfair Display',serif;">PawJoy</span>
      <span class="text-[9px] tracking-[0.18em] uppercase text-[#c8566b]/70 font-medium -mt-0.5">Toys for Happier Tails</span>
    </div>
  </Link>
</template>