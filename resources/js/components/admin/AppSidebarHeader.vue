<script setup lang="ts">
import Breadcrumbs from '@/components/admin/Breadcrumbs.vue';
import { SidebarTrigger } from '@/components/admin/ui/sidebar';
import type { BreadcrumbItemType } from '@/types';
import { useAppearance } from '@/composables/useAppearance';
import { Sun, Moon, ExternalLink } from 'lucide-vue-next';
import { computed } from 'vue';

withDefaults(defineProps<{
    breadcrumbs?: BreadcrumbItemType[];
}>(), {
    breadcrumbs: () => []
});

const { appearance, updateAppearance } = useAppearance();

const isDark = computed(() => {
    if (appearance.value === 'dark') return true;
    if (appearance.value === 'system' && typeof window !== 'undefined') {
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    }
    return false;
});

const toggleTheme = () => {
    updateAppearance(isDark.value ? 'light' : 'dark');
};
</script>

<template>
    <header
        class="flex h-16 shrink-0 items-center justify-between border-b border-rose-100/70 dark:border-neutral-800 bg-white/80 dark:bg-neutral-900/90 backdrop-blur px-6 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-6 z-10"
    >
        <div class="flex items-center gap-3">
            <SidebarTrigger class="-ml-1 text-gray-500 hover:text-[#c8566b] dark:text-neutral-400 dark:hover:text-rose-400 transition-colors" />
            <template v-if="breadcrumbs && breadcrumbs.length > 0">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>

        <div class="flex items-center gap-2.5">
            <!-- View Store Link -->
            <a
                href="/"
                target="_blank"
                class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold text-gray-600 dark:text-neutral-300 hover:text-[#c8566b] dark:hover:text-rose-400 border border-gray-200 dark:border-neutral-700 hover:border-[#c8566b]/30 transition-all bg-white dark:bg-neutral-800 shadow-sm"
                title="Open customer storefront in a new tab"
            >
                <span>View Store</span>
                <ExternalLink class="w-3.5 h-3.5" />
            </a>

            <!-- Dark / Light Mode Toggle Button -->
            <button
                @click="toggleTheme"
                type="button"
                class="p-2 rounded-full text-gray-500 hover:text-[#c8566b] dark:text-neutral-400 dark:hover:text-rose-400 bg-gray-100 dark:bg-neutral-800 border border-gray-200/80 dark:border-neutral-700 transition-all shadow-sm active:scale-95"
                :title="isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
            >
                <Sun v-if="isDark" class="w-4 h-4 text-amber-400 animate-spin-once" />
                <Moon v-else class="w-4 h-4 text-indigo-500" />
            </button>
        </div>
    </header>
</template>
