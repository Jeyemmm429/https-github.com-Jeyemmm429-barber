<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

const page = usePage();
const name = page.props.name;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative grid h-dvh items-stretch lg:grid-cols-2"
    >
        <!-- Left Panel with Background - Enhanced Design -->
        <div
            class="relative hidden flex-col justify-between bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 p-12 text-white lg:flex"
        >
            <!-- Background overlay with subtle pattern -->
            <div class="absolute inset-0 overflow-hidden">
                <div
                    class="absolute inset-0"
                    style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('/image/bg-image.jpg'); background-size: cover; background-position: center;"
                />
                <div class="absolute inset-0 bg-gradient-to-br from-blue-600/10 via-transparent to-transparent" />
            </div>

            <!-- Content on left panel -->
            <div class="relative z-20 flex flex-col space-y-2">
                <Link
                    :href="home()"
                    class="mb-16 inline-flex w-fit items-center rounded-lg bg-white/10 px-4 py-2 text-sm font-semibold transition-all duration-300 hover:bg-white/20 backdrop-blur-sm"
                >
                    <AppLogoIcon
                        class="mr-2 size-5 fill-current text-white"
                    />
                    {{ name }}
                </Link>

                <div class="space-y-8">
                    <div>
                        <h2 class="text-5xl font-bold leading-tight tracking-tight">
                            Welcome Back
                        </h2>
                        <p class="mt-4 text-xl text-white/80">
                            Secure access to your barbershop management platform
                        </p>
                    </div>

                    <!-- Features List with Icons -->
                    <ul class="space-y-4 pt-4">
                        <li class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-blue-400 to-cyan-400">
                                    <svg class="h-6 w-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold text-white">Fast & Responsive</h3>
                                <p class="text-sm text-white/70">Optimized for seamless performance</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-green-400 to-emerald-400">
                                    <svg class="h-6 w-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold text-white">Secure & Protected</h3>
                                <p class="text-sm text-white/70">Enterprise-grade security standards</p>
                            </div>
                        </li>
                        <li class="flex items-start space-x-4">
                            <div class="flex-shrink-0">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-purple-400 to-pink-400">
                                    <svg class="h-6 w-6 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5-4a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                            </div>
                            <div>
                                <h3 class="font-semibold text-white">Easy Management</h3>
                                <p class="text-sm text-white/70">Simple and intuitive interface</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Footer on left panel -->
            <div class="relative z-20 text-sm text-white/60">
                <p>&copy; 2026 {{ name }}. All rights reserved.</p>
            </div>
        </div>

        <!-- Right Panel with Form - Enhanced Design -->
        <div class="flex w-full flex-col items-center justify-center bg-white px-6 py-8 dark:bg-neutral-950 sm:px-8 lg:px-12">
            <div
                class="w-full max-w-md animate-in fade-in-50 duration-500"
            >
                <!-- Logo for mobile -->
                <div class="mb-8 flex lg:hidden">
                    <Link
                        :href="home()"
                        class="flex items-center space-x-2 text-xl font-bold text-neutral-900 dark:text-white"
                    >
                        <AppLogoIcon
                            class="size-8 fill-current"
                        />
                        <span>{{ name }}</span>
                    </Link>
                </div>

                <!-- Card Container -->
                <div>
                    <div class="mb-2 space-y-1">
                        <h1
                            v-if="title"
                            class="text-3xl font-bold tracking-tight text-neutral-900 dark:text-white"
                        >
                            {{ title }}
                        </h1>
                        <p
                            v-if="description"
                            class="text-base text-neutral-600 dark:text-neutral-400"
                        >
                            {{ description }}
                        </p>
                    </div>

                    <div class="mt-8">
                        <slot />
                    </div>
                </div>

                <!-- Divider with text -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-neutral-200 dark:border-neutral-800" />
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="bg-white px-2 text-neutral-600 dark:bg-neutral-950 dark:text-neutral-400">
                            Protected by enterprise security
                        </span>
                    </div>
                </div>

                <!-- Footer Links -->
                <p class="text-center text-xs text-neutral-500 dark:text-neutral-400">
                    By continuing, you agree to our
                    <a href="#" class="font-medium text-neutral-700 underline transition-colors hover:text-neutral-900 dark:text-neutral-300 dark:hover:text-neutral-100">
                        Terms of Service
                    </a>
                    and
                    <a href="#" class="font-medium text-neutral-700 underline transition-colors hover:text-neutral-900 dark:text-neutral-300 dark:hover:text-neutral-100">
                        Privacy Policy
                    </a>
                </p>
            </div>
        </div>
    </div>
</template>
