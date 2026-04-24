<script setup lang="ts">
import { Form, Head, setLayoutProps } from '@inertiajs/vue3';
import { computed, ref, watchEffect } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { store } from '@/routes/two-factor/login';
import type { TwoFactorConfigContent } from '@/types';

const authConfigContent = computed<TwoFactorConfigContent>(() => {
    if (showRecoveryInput.value) {
        return {
            title: 'Recovery code',
            description:
                'Please confirm access to your account by entering one of your emergency recovery codes.',
            buttonText: 'login using an authentication code',
        };
    }

    return {
        title: 'Authentication code',
        description:
            'Enter the authentication code provided by your authenticator application.',
        buttonText: 'login using a recovery code',
    };
});

watchEffect(() => {
    setLayoutProps({
        title: authConfigContent.value.title,
        description: authConfigContent.value.description,
    });
});

const showRecoveryInput = ref<boolean>(false);

const toggleRecoveryMode = (clearErrors: () => void): void => {
    showRecoveryInput.value = !showRecoveryInput.value;
    clearErrors();
    code.value = '';
};

const code = ref<string>('');
</script>

<template>
    <Head title="Two-factor authentication" />

    <div class="space-y-6">
        <template v-if="!showRecoveryInput">
            <Form
                v-bind="store.form()"
                class="space-y-5"
                reset-on-error
                @error="code = ''"
                #default="{ errors, processing, clearErrors }"
            >
                <input type="hidden" name="code" :value="code" />
                <div
                    class="flex flex-col items-center justify-center space-y-4 text-center"
                >
                    <div class="text-sm text-neutral-600 dark:text-neutral-400">
                        Enter the 6-digit code from your authenticator app
                    </div>
                    <div class="flex w-full items-center justify-center">
                        <InputOTP
                            id="otp"
                            v-model="code"
                            :maxlength="6"
                            :disabled="processing"
                            autofocus
                        >
                            <InputOTPGroup>
                                <InputOTPSlot
                                    v-for="index in 6"
                                    :key="index"
                                    :index="index - 1"
                                    class="rounded-lg border-2 border-neutral-200 dark:border-neutral-700"
                                />
                            </InputOTPGroup>
                        </InputOTP>
                    </div>
                    <InputError :message="errors.code" />
                </div>
                <Button
                    type="submit"
                    size="lg"
                    class="w-full h-11 rounded-lg bg-blue-600 font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-700 hover:shadow-lg active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
                    :disabled="processing"
                >
                    {{ processing ? 'Verifying...' : 'Verify code' }}
                </Button>
                <div class="text-center text-sm text-neutral-600 dark:text-neutral-400">
                    Don't have your phone?
                    <button
                        type="button"
                        class="font-semibold text-blue-600 transition-colors duration-200 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>

        <template v-else>
            <Form
                v-bind="store.form()"
                class="space-y-5 pt-2"
                reset-on-error
                #default="{ errors, processing, clearErrors }"
            >
                <div
                    class="text-center text-sm text-neutral-600 dark:text-neutral-400"
                >
                    Enter one of your emergency recovery codes
                </div>
                <div class="grid gap-2.5">
                    <Input
                        name="recovery_code"
                        type="text"
                        placeholder="XXXX-XXXX-XXXX"
                        :autofocus="showRecoveryInput"
                        required
                        class="h-11 rounded-lg border-neutral-300 bg-white px-4 text-neutral-900 placeholder-neutral-500 transition-all duration-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-900 dark:text-white dark:placeholder-neutral-400"
                    />
                    <InputError :message="errors.recovery_code" />
                </div>
                <Button
                    type="submit"
                    size="lg"
                    class="w-full h-11 rounded-lg bg-blue-600 font-semibold text-white shadow-md transition-all duration-200 hover:bg-blue-700 hover:shadow-lg active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
                    :disabled="processing"
                >
                    {{ processing ? 'Verifying...' : 'Verify recovery code' }}
                </Button>

                <div class="text-center text-sm text-neutral-600 dark:text-neutral-400">
                    Have your phone?
                    <button
                        type="button"
                        class="font-semibold text-blue-600 transition-colors duration-200 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                        @click="() => toggleRecoveryMode(clearErrors)"
                    >
                        {{ authConfigContent.buttonText }}
                    </button>
                </div>
            </Form>
        </template>
    </div>
</template>
