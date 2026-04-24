<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';
import { send } from '@/routes/verification';

type Props = {
    mustVerifyEmail: boolean;
    status?: string;
};

defineProps<Props>();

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

    <div class="flex flex-col space-y-8">
        <Heading
            variant="small"
            title="Profile information"
            description="Update your name and email address"
        />

        <Form
            v-bind="ProfileController.update.form()"
            class="space-y-6 rounded-xl border border-border/60 bg-card/50 p-6 shadow-sm dark:bg-slate-900/50"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="grid gap-2.5">
                    <Label for="name" class="font-semibold text-neutral-900 dark:text-white">Full Name</Label>
                    <Input
                        id="name"
                        class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                        name="name"
                        :default-value="user.name"
                        required
                        autocomplete="name"
                        placeholder="Full name"
                    />
                    <InputError class="text-xs" :message="errors.name" />
                </div>

                <div class="grid gap-2.5">
                    <Label for="email" class="font-semibold text-neutral-900 dark:text-white">Email Address</Label>
                    <Input
                        id="email"
                        type="email"
                        class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                        name="email"
                        :default-value="user.email"
                        required
                        autocomplete="username"
                        placeholder="Email address"
                    />
                    <InputError class="text-xs" :message="errors.email" />
                </div>
            </div>

            <div v-if="mustVerifyEmail && !user.email_verified_at" class="rounded-lg bg-amber-50/50 p-4 dark:bg-amber-900/20">
                <p class="text-sm text-amber-800 dark:text-amber-200">
                    Your email address is unverified.
                    <Link
                        :href="send()"
                        as="button"
                        class="font-semibold text-amber-900 underline decoration-amber-200 underline-offset-2 transition-colors duration-300 ease-out hover:decoration-amber-400 dark:text-amber-100 dark:decoration-amber-700 dark:hover:decoration-amber-500"
                    >
                        Click here to resend the verification email.
                    </Link>
                </p>

                <div
                    v-if="status === 'verification-link-sent'"
                    class="mt-2 text-xs font-semibold text-green-600 dark:text-green-400"
                >
                    ✓ A new verification link has been sent to your email address.
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4">
                <Button :disabled="processing" data-test="update-profile-button" size="lg">
                    {{ processing ? 'Saving...' : 'Save Changes' }}
                </Button>
            </div>
        </Form>
    </div>

    <div class="mt-12 border-t border-border/50 pt-8">
        <DeleteUser />
    </div>
</template>
