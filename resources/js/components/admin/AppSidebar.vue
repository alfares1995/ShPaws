<script setup lang="ts">
import NavFooter from '@/components/admin/NavFooter.vue';
import NavMain from '@/components/admin/NavMain.vue';
import NavUser from '@/components/admin/NavUser.vue';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/admin/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    Package,
    Layers,
    Tag,
    ShoppingBag,
    Users,
    MessageSquare,
    Settings,
    Store,
    HelpCircle
} from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/admin/dashboard',
        icon: LayoutDashboard,
    },
    {
        title: 'Products',
        href: '/admin/product',
        icon: Package,
    },
    {
        title: 'Categories',
        href: '/admin/category',
        icon: Layers,
    },
    {
        title: 'Brands',
        href: '/admin/brands',
        icon: Tag,
    },
    {
        title: 'Orders',
        href: '/admin/orders',
        icon: ShoppingBag,
    },
    {
        title: 'Users',
        href: '/admin/users',
        icon: Users,
    },
    {
        title: 'Contact Messages',
        href: '/admin/contacts',
        icon: MessageSquare,
    },
    {
        title: 'Settings',
        href: '/settings/profile',
        icon: Settings,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Storefront',
        href: '/',
        icon: Store,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset" class="border-r border-rose-100/70 dark:border-neutral-800 bg-white dark:bg-neutral-900">
        <SidebarHeader class="border-b border-rose-100/50 dark:border-neutral-800/60 pb-3">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child class="hover:bg-rose-50 dark:hover:bg-neutral-800">
                        <Link :href="route('admin.dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="pt-2">
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter class="border-t border-rose-100/50 dark:border-neutral-800/60 pt-2">
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
