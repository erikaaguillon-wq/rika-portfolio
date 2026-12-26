<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

const { showLogo = true } = defineProps<{
    title?: string;
    description?: string;
    showLogo?: boolean;
}>();
</script>

<template>
    <div
        class="auth-theme flex min-h-svh flex-col items-center justify-center bg-[#0a0a0a] px-4 py-10 text-[#f5f5f0] font-serif"
    >
        <div class="w-full max-w-md">
            <div class="flex flex-col gap-7">
                <header class="flex flex-col items-center gap-5 text-center">
                    <Link
                        v-if="showLogo"
                        :href="home()"
                        class="flex flex-col items-center gap-2 rounded-md text-[#d4af37] transition-colors hover:text-[#f5f5f0] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#d4af37]"
                    >
                        <div
                            class="flex size-12 items-center justify-center rounded-xl border border-[#d4af37] bg-[#111111] shadow-md"
                        >
                            <AppLogoIcon
                                class="size-7 fill-current text-[#d4af37]"
                            />
                        </div>
                    </Link>
                    <div class="space-y-2">
                        <h1
                            class="text-2xl font-semibold tracking-wide text-[#d4af37]"
                        >
                            {{ title }}
                        </h1>
                        <p class="text-sm leading-relaxed text-[#f5f5f0]">
                            {{ description }}
                        </p>
                    </div>
                </header>
                <main
                    class="rounded-xl border border-[#d4af37] bg-[#111111] p-6 shadow-lg sm:p-8"
                >
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-theme {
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
    --accent: #d4af37;
    --accent-foreground: #0a0a0a;
    --border: #d4af37;
    --input: #d4af37;
    --ring: #d4af37;
    color-scheme: dark;
}
</style>
