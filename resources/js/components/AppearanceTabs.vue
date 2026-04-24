<script setup lang="ts">
import { Monitor, Moon, Sun } from 'lucide-vue-next';
import { useAppearance } from '@/composables/useAppearance';

const { appearance, updateAppearance } = useAppearance();

const tabs = [
    { value: 'light', Icon: Sun, label: 'Light' },
    { value: 'dark', Icon: Moon, label: 'Dark' },
    { value: 'system', Icon: Monitor, label: 'System' },
] as const;
</script>

<template>
    <div class="rounded-xl border border-border/60 bg-card/50 p-6 shadow-sm dark:bg-slate-900/50">
        <div class="space-y-4">
            <div>
                <h3 class="text-sm font-semibold text-foreground">Theme</h3>
                <p class="mt-1 text-xs text-muted-foreground">
                    Choose how the app appears to you
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <button
                    v-for="{ value, Icon, label } in tabs"
                    :key="value"
                    @click="updateAppearance(value)"
                    :class="[
                        'relative flex flex-col items-center gap-3 rounded-lg border-2 p-4 transition-all',
                        appearance === value
                            ? 'border-blue-500 bg-blue-50/50 dark:border-blue-500 dark:bg-blue-900/20'
                            : 'border-border/40 bg-background/50 hover:border-border/60 dark:bg-slate-800/30',
                    ]"
                >
                    <div
                        :class="[
                            'rounded-lg p-3 transition-colors',
                            appearance === value
                                ? 'bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-400'
                                : 'bg-muted text-muted-foreground group-hover:bg-blue-100/50',
                        ]"
                    >
                        <component :is="Icon" class="h-6 w-6" />
                    </div>
                    <div class="text-center">
                        <p class="text-sm font-semibold text-foreground">{{ label }}</p>
                    </div>
                    <div
                        v-if="appearance === value"
                        class="absolute top-3 right-3 rounded-full bg-blue-600 p-1"
                    >
                        <svg
                            class="h-3 w-3 text-white"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </div>
                </button>
            </div>
        </div>
    </div>
</template>
