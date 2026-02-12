<script setup lang="ts">
import {
    BookOpen,
    Clock,
    FileCheck,
    Folder,
    Home,
    Users,
    Wallet,
} from 'lucide-vue-next';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
// import { Link } from '@inertiajs/vue3';
import AppLogo from './AppLogo.vue';
import { useAcl } from '@/composables/useAcl';


const { hasRole } = useAcl();

/**
 * Decide where Dashboard & Logo should go
 */
const dashboardHref =
    hasRole('admin') || hasRole('super_admin')
        ? '/dashboard/admin'
        : hasRole('manager')
          ? '/dashboard/manager'
          : hasRole('station')
            ? '/dashboard/station'
            : '/dashboard';

/**
 * Main navigation items (ROLE-BASED)
 */
const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboardHref,
        icon: Home,
    },

    // Admin & Super Admin
    ...(hasRole('admin') || hasRole('super_admin')
        ? [
              {
                  title: 'Users',
                  href: '/users',
                  icon: Users,
              },
              {
                  title: 'Attendance',
                  href: '/attendance',
                  icon: Clock,
              },
              {
                  title: 'Payroll',
                  href: '/payroll',
                  icon: Wallet,
              },
          ]
        : []),

    // Manager
    ...(hasRole('manager')
        ? [
              {
                  title: 'Team Attendance',
                  href: '/attendance',
                  icon: FileCheck,
              },
              {
                  title: 'Users',
                  href: '/users',
                  icon: Users,
              },
          ]
        : []),

    // Employee
    ...(hasRole('employee')
        ? [
              {
                  title: 'My Attendance',
                  href: '/attendance',
                  icon: Clock,
              },
              {
                  title: 'My Payroll',
                  href: '/payroll',
                  icon: Wallet,
              },
          ]
        : []),
];

/**
 * Footer navigation (public links)
 */
const footerNavItems: NavItem[] = [
    {
        title: 'About Us',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Contact Us',
        href: 'https://www.facebook.com/share/1CGwKfVQSw',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="floating">
        <!-- Header / Logo -->
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboardHref">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <!-- Main Navigation -->
        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <!-- Footer -->
        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>

    <slot />
</template>
