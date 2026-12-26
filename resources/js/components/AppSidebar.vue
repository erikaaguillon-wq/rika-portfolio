<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    FolderKanban,
    Inbox,
    LayoutGrid,
    Settings,
} from '@lucide/vue';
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
import { dashboard, inbox } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Manage Projects',
        href: '/dashboard/projects',
        icon: FolderKanban,
    },
    {
        title: 'Inbox',
        href: inbox(),
        icon: Inbox,
    },
    {
        title: 'Settings',
        href: editProfile(),
        icon: Settings,
    },
];

</script>

<template>
    <Sidebar
        collapsible="icon"
        variant="inset"
        class="border-r border-[#d4af37] bg-[#0a0a0a]"
    >
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link
                            :href="dashboard()"
                            class="text-[#d4af37] hover:text-[#d4af37]"
                        >
                            <span
                                class="truncate text-base font-semibold tracking-wide"
                            >
                                Rika Portfolio
                            </span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="sidebar-nav-colors">
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>

<style scoped>
.sidebar-nav-colors :deep([data-sidebar='group-label']) {
    color: #d4af37;
}

.sidebar-nav-colors :deep([data-sidebar='menu-button'] svg) {
    color: #d4af37;
}

.sidebar-nav-colors :deep([data-sidebar='menu-button'][data-active='true']) {
    border: 1px solid #d4af37;
    background-color: #111111;
    color: #d4af37;
}
</style>
