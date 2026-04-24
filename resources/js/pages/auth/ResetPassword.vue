<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { update } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Reset password',
        description: 'Please enter your new password below',
    },
});

const props = defineProps<{
    token: string;
    email: string;
}>();

const inputEmail = ref(props.email);
</script>

<template>
    <Head title="Reset password" />

    <Form
        v-bind="update.form()"
        :transform="(data) => ({ ...data, token, email })"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-5 pt-2">
            <div class="grid gap-2.5">
                <Label for="email" class="font-semibold text-neutral-900 dark:text-white">Email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    v-model="inputEmail"
                    readonly
                    class="h-11 rounded-lg border-neutral-300 bg-neutral-100 px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 dark:border-neutral-600 dark:bg-neutral-800 dark:text-white dark:placeholder-neutral-400 disabled:cursor-not-allowed"
                    disabled
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2.5">
                <Label for="password" class="font-semibold text-neutral-900 dark:text-white">New password</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    autofocus
                    placeholder="At least 12 characters"
                    class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                />
                <InputError :message="errors.password" />
                <p class="text-xs text-neutral-500 dark:text-neutral-400">
                    Must contain uppercase, lowercase, numbers, and symbols
                </p>
            </div>

            <div class="grid gap-2.5">
                <Label for="password_confirmation" class="font-semibold text-neutral-900 dark:text-white">
                    Confirm password
                </Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Re-enter your new password"
                    class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="mt-4 h-11 w-full rounded-lg bg-blue-600 font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-700 hover:shadow-lg active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="processing"
                data-test="reset-password-button"
            >
                <Spinner v-if="processing" class="mr-2 h-4 w-4" />
                {{ processing ? 'Resetting password...' : 'Reset password' }}
            </Button>
        </div>
    </Form>
</template>
