<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: editProfile(),
    },
    {
        title: 'Security',
        href: editSecurity(),
    },
    {
        title: 'Appearance',
        href: editAppearance(),
    },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
</script>

<template>
    <div
        class="mx-auto min-w-0 w-full max-w-7xl p-4 text-[#f5f5f0] sm:p-6 md:p-8"
    >
        <Heading
            class="mb-8 text-center text-[#d4af37]"
            title="Settings"
        />

        <div class="flex flex-col gap-6 lg:flex-row lg:gap-10">
            <aside
                class="w-full max-w-xl lg:w-56 lg:shrink-0 lg:border-r lg:border-[#d4af37] lg:pr-6"
            >
                <nav
                    class="flex flex-col gap-2"
                    aria-label="Settings"
                >
                    <Button
                        v-for="item in sidebarNavItems"
                        :key="toUrl(item.href)"
                        variant="ghost"
                        :class="[
                            'h-10 w-full justify-start rounded-md border border-transparent px-4 text-[#f5f5f0] transition-colors hover:border-[#d4af37] hover:bg-[#111111] hover:text-[#d4af37]',
                            {
                                'border-[#d4af37] bg-[#111111] text-[#d4af37]':
                                    isCurrentOrParentUrl(item.href),
                            },
                        ]"
                        as-child
                    >
                        <Link :href="item.href">
                            <component
                                :is="item.icon"
                                class="h-4 w-4 text-[#d4af37]"
                            />
                            {{ item.title }}
                        </Link>
                    </Button>
                </nav>
            </aside>

            <Separator class="my-2 border-[#d4af37] lg:hidden" />

            <div class="min-w-0 flex-1 lg:pl-2">
                <section class="w-full max-w-2xl space-y-8">
                    <slot />
                </section>
            </div>
        </div>
    </div>
</template>
