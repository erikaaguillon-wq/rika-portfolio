<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Code2, FolderKanban, Inbox } from '@lucide/vue';
import Heading from '@/components/Heading.vue';

defineProps<{
    projectCount: number;
    skills: string[];
    messagesCount: number;
    unreadMessagesCount: number;
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div
        class="mx-auto flex h-full w-full max-w-7xl min-w-0 flex-1 flex-col gap-6 p-4 sm:p-6 md:p-8"
    >
        <Heading
            class="mb-0 text-[#d4af37]"
            title="Dashboard"
            
        />

        <div class="grid auto-rows-fr grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 lg:grid-cols-3">
            <section
                class="group flex h-full flex-col justify-between rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_0_14px_rgba(212,175,55,0.14)] sm:p-6"
            >
                <div class="flex items-center gap-3">
                    <FolderKanban
                        class="size-6 shrink-0 text-[#d4af37]"
                        aria-hidden="true"
                    />
                    <h2 class="text-lg font-semibold text-[#d4af37]">
                        Projects
                    </h2>
                </div>
                <p class="mt-6 text-4xl font-semibold">{{ projectCount }}</p>
                <Link
                    href="/dashboard/projects"
                    class="mt-6 inline-flex font-medium text-[#d4af37] underline-offset-4 hover:underline"
                >
                    Manage Projects
                </Link>
            </section>

            <section
                class="group flex h-full flex-col justify-between rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_0_14px_rgba(212,175,55,0.14)] sm:p-6"
            >
                <div class="flex items-center gap-3">
                    <Code2
                        class="size-6 shrink-0 text-[#d4af37]"
                        aria-hidden="true"
                    />
                    <h2 class="text-lg font-semibold text-[#d4af37]">
                        Skills
                    </h2>
                </div>
                <p class="mt-6 text-4xl font-semibold">{{ skills.length }}</p>
                <p class="mt-2 min-h-10 text-sm leading-5 text-[#777777]">
                    {{ skills.join(', ') }}
                </p>
                <Link
                    href="/#skills"
                    class="mt-6 inline-flex font-medium text-[#d4af37] underline-offset-4 hover:underline"
                >
                    View Skills
                </Link>
            </section>

            <section
                class="group flex h-full flex-col justify-between rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_0_14px_rgba(212,175,55,0.14)] sm:p-6"
            >
                <div class="flex items-center gap-3">
                    <Inbox
                        class="size-6 shrink-0 text-[#d4af37]"
                        aria-hidden="true"
                    />
                    <h2 class="text-lg font-semibold text-[#d4af37]">
                        Messages
                    </h2>
                </div>
                <p class="mt-6 text-4xl font-semibold">{{ messagesCount }}</p>
                <p class="mt-2 min-h-5 text-sm text-[#777777]">
                    {{ unreadMessagesCount }} unread
                </p>
                <Link
                    href="/dashboard/inbox"
                    class="mt-6 inline-flex font-medium text-[#d4af37] underline-offset-4 hover:underline"
                >
                    View Inbox
                </Link>
            </section>
        </div>
    </div>
</template>
