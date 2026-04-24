<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineOptions({
    layout: {
        title: 'Verify email',
        description:
            'Please verify your email address by clicking on the link we just emailed to you.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Email verification" />

    <div class="space-y-6">
        <div
            v-if="status === 'verification-link-sent'"
            class="rounded-lg bg-emerald-50 p-4 text-sm font-medium text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400"
        >
            A new verification link has been sent to the email address you
            provided during registration.
        </div>

        <div class="text-center">
            <p class="text-sm text-neutral-600 dark:text-neutral-400">
                Please check your email inbox and click the verification link to
                complete your registration.
            </p>
        </div>

        <Form
            v-bind="send.form()"
            class="space-y-4 pt-4"
            v-slot="{ processing }"
        >
            <Button
                type="submit"
                size="lg"
                class="w-full h-11 rounded-lg bg-blue-600 font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-700 hover:shadow-lg active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="processing"
            >
                <Spinner v-if="processing" class="mr-2 h-4 w-4" />
                {{ processing ? 'Sending...' : 'Resend verification email' }}
            </Button>
        </Form>

        <div class="flex items-center justify-center pt-4">
            <TextLink
                :href="logout()"
                as="button"
                class="text-sm font-semibold text-blue-600 transition-colors hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
            >
                Log out
            </TextLink>
        </div>
    </div>
</template>
