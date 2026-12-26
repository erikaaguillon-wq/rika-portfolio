<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';

type InboxMessage = {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    is_read: boolean;
    created_at: string;
};

const props = defineProps<{
    messages: InboxMessage[];
}>();

const deletingMessageId = ref<number | null>(null);
const markingReadMessageId = ref<number | null>(null);
const timestampFormatter = new Intl.DateTimeFormat(undefined, {
    dateStyle: 'medium',
    timeStyle: 'short',
});

function formatTimestamp(timestamp: string): string {
    return timestampFormatter.format(new Date(timestamp));
}

function markAsRead(message: InboxMessage): void {
    router.patch(`/dashboard/inbox/${message.id}/read`, {}, {
        preserveScroll: true,
        onStart: () => (markingReadMessageId.value = message.id),
        onFinish: () => (markingReadMessageId.value = null),
    });
}

function deleteMessage(message: InboxMessage): void {
    if (window.confirm(`Delete the message from ${message.name}?`)) {
        router.delete(`/dashboard/inbox/${message.id}`, {
            preserveScroll: true,
            onStart: () => (deletingMessageId.value = message.id),
            onFinish: () => (deletingMessageId.value = null),
        });
    }
}
</script>

<template>
    <Head title="Inbox" />

    <div
        class="mx-auto flex h-full w-full max-w-7xl min-w-0 flex-1 flex-col gap-6 bg-[#0a0a0a] p-4 text-[#f5f5f0] sm:p-6 md:p-8"
    >
        <Heading
            class="mb-0 text-[#d4af37]"
            title="Inbox"
        />

        <section
            v-if="props.messages.length === 0"
            class="w-full rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] shadow-sm sm:p-6"
        >
            <p class="text-sm leading-6 text-[#777777]">Your inbox is empty.</p>
        </section>

        <div v-else class="space-y-4">
            <article
                v-for="message in props.messages"
                :key="message.id"
                class="min-w-0 rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] shadow-sm sm:p-6"
            >
                <div
                    class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
                >
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="break-words text-lg font-semibold text-[#d4af37]">
                                {{ message.subject }}
                            </h2>
                            <span
                                v-if="!message.is_read"
                                class="rounded-full border border-[#d4af37] px-2.5 py-1 text-xs font-medium text-[#d4af37]"
                            >
                                Unread
                            </span>
                            <span
                                v-else
                                class="rounded-full border border-[#d4af37]/50 px-2.5 py-1 text-xs font-medium text-[#777777]"
                            >
                                Read
                            </span>
                        </div>
                        <p class="mt-2 break-words text-sm text-[#f5f5f0]">
                            {{ message.name }}
                            <span class="px-1 text-[#777777]">·</span>
                            <a
                                :href="`mailto:${message.email}`"
                                class="text-[#d4af37] underline-offset-4 hover:underline"
                            >
                                {{ message.email }}
                            </a>
                        </p>
                        <time
                            :datetime="message.created_at"
                            class="mt-1 block text-sm text-[#777777]"
                        >
                            {{ formatTimestamp(message.created_at) }}
                        </time>
                    </div>

                    <div class="flex w-full shrink-0 flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
                        <Button
                            v-if="!message.is_read"
                            type="button"
                            variant="outline"
                            class="h-10 w-full border-[#d4af37] bg-[#0a0a0a] px-4 text-[#d4af37] hover:bg-[#111111] hover:text-[#d4af37] sm:w-auto"
                            :disabled="markingReadMessageId === message.id"
                            @click="markAsRead(message)"
                        >
                            Mark as Read
                        </Button>
                        <Button
                            type="button"
                            class="h-10 w-full bg-[#d4af37] px-4 text-[#0a0a0a] hover:bg-[#d4af37]/90 sm:w-auto"
                            :disabled="deletingMessageId === message.id"
                            @click="deleteMessage(message)"
                        >
                            Delete
                        </Button>
                    </div>
                </div>

                <p
                    class="mt-5 border-t border-[#d4af37]/40 pt-4 leading-7 text-[#f5f5f0] break-words whitespace-pre-wrap"
                >
                    {{ message.message }}
                </p>
            </article>
        </div>
    </div>
</template>
