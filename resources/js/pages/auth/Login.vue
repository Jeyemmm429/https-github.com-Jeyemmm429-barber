<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();
</script>

<template>
    <Head title="Log in" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div
            v-if="status"
            class="rounded-lg bg-emerald-50 p-4 text-sm font-medium text-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-400"
        >
            {{ status }}
        </div>

        <div class="grid gap-5 pt-2">
            <div class="grid gap-2.5">
                <Label for="email" class="font-semibold text-neutral-900 dark:text-white">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="name@example.com"
                    class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2.5">
                <div class="flex items-center justify-between">
                    <Label for="password" class="font-semibold text-neutral-900 dark:text-white">Password</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-xs font-semibold text-blue-600 transition-colors hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                        :tabindex="5"
                    >
                        Forgot password?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center space-x-2.5 pt-1">
                <Checkbox
                    id="remember"
                    name="remember"
                    :tabindex="3"
                    class="h-4 w-4 rounded border-neutral-300 text-blue-600 transition-colors focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600"
                />
                <Label
                    for="remember"
                    class="text-sm font-medium text-neutral-700 dark:text-neutral-300"
                >
                    Remember me
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 h-11 w-full rounded-lg bg-blue-600 font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-700 hover:shadow-lg active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" class="mr-2 h-4 w-4" />
                {{ processing ? 'Logging in...' : 'Log in' }}
            </Button>
        </div>

        <div v-if="canRegister" class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-neutral-200 dark:border-neutral-700" />
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="bg-white px-3 text-neutral-600 dark:bg-neutral-950 dark:text-neutral-400">
                    New here?
                </span>
            </div>
        </div>

        <Button
            v-if="canRegister"
            as-child
            variant="outline"
            class="w-full h-11 rounded-lg border-neutral-300 font-semibold transition-all duration-200 hover:bg-neutral-50 dark:border-neutral-600 dark:hover:bg-neutral-900"
        >
            <TextLink :href="register()" :tabindex="5" class="w-full">
                Create an account
            </TextLink>
        </Button>
    </Form>
</template>
