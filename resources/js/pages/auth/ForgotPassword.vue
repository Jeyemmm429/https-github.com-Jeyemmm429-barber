<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Forgot password',
        description: 'Enter your email to receive a password reset link',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Forgot password" />

    <div class="space-y-6">
        <div
            v-if="status"
            class="rounded-lg bg-emerald-50 p-4 text-sm font-medium text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400"
        >
            {{ status }}
        </div>

        <Form v-bind="email.form()" v-slot="{ errors, processing }">
            <div class="grid gap-5 pt-2">
                <div class="grid gap-2.5">
                    <Label for="email" class="font-semibold text-neutral-900 dark:text-white">Email address</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="off"
                        autofocus
                        placeholder="you@example.com"
                        class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                    />
                    <InputError :message="errors.email" />
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">
                        We'll send a password reset link to this address
                    </p>
                </div>

                <Button
                    type="submit"
                    class="mt-4 h-11 w-full rounded-lg bg-blue-600 font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-700 hover:shadow-lg active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
                    :disabled="processing"
                    data-test="email-password-reset-link-button"
                >
                    <Spinner v-if="processing" class="mr-2 h-4 w-4" />
                    {{
                        processing
                            ? 'Sending link...'
                            : 'Send password reset link'
                    }}
                </Button>
            </div>
        </Form>

        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-neutral-200 dark:border-neutral-700" />
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="bg-white px-3 text-neutral-600 dark:bg-neutral-950 dark:text-neutral-400">
                    Remember your password?
                </span>
            </div>
        </div>

        <Button
            as-child
            variant="outline"
            class="w-full rounded-lg border-neutral-200 font-semibold transition-all duration-200 hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-900"
        >
            <TextLink :href="login()" class="w-full">
                Return to login
            </TextLink>
        </Button>
    </div>
</template>
