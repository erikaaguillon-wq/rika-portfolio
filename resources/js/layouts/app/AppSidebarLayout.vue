<script setup lang="ts">
import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <div class="dashboard-theme min-h-svh w-full min-w-0 overflow-x-clip bg-[#0a0a0a] text-[#f5f5f0]">
        <AppShell variant="sidebar">
            <AppSidebar />
            <AppContent variant="sidebar" class="min-w-0 overflow-x-clip">
                <AppSidebarHeader :breadcrumbs="breadcrumbs" />
                <slot />
            </AppContent>
            <Toaster />
        </AppShell>
    </div>
</template>

<style scoped>
.dashboard-theme {
    --background: #0a0a0a;
    --foreground: #f5f5f0;
    --card: #111111;
    --card-foreground: #f5f5f0;
    --popover: #111111;
    --popover-foreground: #f5f5f0;
    --primary: #d4af37;
    --primary-foreground: #0a0a0a;
    --secondary: #111111;
    --secondary-foreground: #f5f5f0;
    --muted: #111111;
    --muted-foreground: #777777;
    --accent: #111111;
    --accent-foreground: #d4af37;
    --border: #d4af37;
    --input: #d4af37;
    --ring: #d4af37;
    --sidebar: #0a0a0a;
    --sidebar-foreground: #f5f5f0;
    --sidebar-primary: #d4af37;
    --sidebar-primary-foreground: #0a0a0a;
    --sidebar-accent: #111111;
    --sidebar-accent-foreground: #d4af37;
    --sidebar-border: #d4af37;
    --sidebar-ring: #d4af37;
}
</style>
