<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Profile settings',
                href: edit(),
            },
        ],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Profile settings" />

    <h1 class="sr-only">Profile settings</h1>

    <div class="flex flex-col gap-6">
        <Heading
            class="mb-0 text-[#d4af37]"
            variant="small"
            title="Profile"
        />

        <section
            class="min-w-0 rounded-xl border border-[#d4af37] bg-[#111111] p-4 text-[#f5f5f0] sm:p-6"
        >
            <Form
                v-bind="ProfileController.update.form()"
                class="min-w-0 space-y-6"
                v-slot="{ errors, processing }"
            >
                <div class="grid gap-2">
                    <Label for="name" class="text-[#d4af37]">Name</Label>
                    <Input
                        id="name"
                        class="mt-1 block w-full border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                        name="name"
                        :default-value="user.name"
                        required
                        autocomplete="name"
                        placeholder="Full name"
                    />
                    <InputError :message="errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email" class="text-[#d4af37]">
                        Email address
                    </Label>
                    <Input
                        id="email"
                        type="email"
                        class="mt-1 block w-full border-[#d4af37] bg-[#0a0a0a] text-[#f5f5f0] placeholder:text-[#777777] focus-visible:border-[#d4af37] focus-visible:ring-[#d4af37]"
                        name="email"
                        :default-value="user.email"
                        required
                        autocomplete="username"
                        placeholder="Email address"
                    />
                    <InputError :message="errors.email" />
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                    <Button
                        :disabled="processing"
                        class="bg-[#d4af37] text-[#0a0a0a] hover:bg-[#d4af37]/90"
                        data-test="update-profile-button"
                    >
                        Save
                    </Button>
                </div>
            </Form>
        </section>
    </div>
</template>
