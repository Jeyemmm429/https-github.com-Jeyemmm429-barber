<script setup lang="ts">
import { computed } from 'vue';
import { Star } from 'lucide-vue-next';
import type { SatisfactionMetric } from '@/types/dashboard';

interface Props {
  satisfaction: SatisfactionMetric;
}

const { satisfaction } = defineProps<Props>();

const stars = computed(() => {
  const rating = Math.round(Math.min(Math.max(satisfaction.rating, 0), 5) * 2) / 2;
  const fullStars = Math.floor(rating);
  const hasHalf = rating % 1 !== 0;
  return { fullStars, hasHalf };
});
</script>

<template>
  <div class="rounded-lg border border-border/50 bg-gradient-to-br from-amber-50 to-orange-50 p-6 shadow-sm dark:from-slate-900 dark:to-slate-950">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-sm font-medium text-muted-foreground">Customer Satisfaction</p>
        <div class="mt-3 flex items-baseline gap-2">
          <span class="text-4xl font-bold text-foreground">{{ satisfaction.rating }}</span>
          <span class="text-lg text-muted-foreground">/5</span>
        </div>
        <div class="mt-2 flex items-center gap-1">
          <div v-for="i in 5" :key="i" class="inline-block">
            <Star
              v-if="i <= stars.fullStars"
              class="h-4 w-4 fill-amber-400 text-amber-400"
            />
            <Star
              v-else-if="i === stars.fullStars + 1 && stars.hasHalf"
              class="h-4 w-4 fill-amber-200 text-amber-400"
            />
            <Star v-else class="h-4 w-4 text-gray-300 dark:text-gray-600" />
          </div>
        </div>
        <p class="mt-2 text-xs text-muted-foreground">{{ satisfaction.totalReviews }} reviews</p>
      </div>

      <!-- Circular Progress -->
      <div class="relative h-24 w-24">
        <svg class="h-full w-full transform -rotate-90" viewBox="0 0 100 100">
          <!-- Background circle -->
          <circle
            cx="50"
            cy="50"
            r="45"
            fill="none"
            stroke="currentColor"
            stroke-width="8"
            class="text-gray-200 dark:text-gray-700"
          />
          <!-- Progress circle -->
          <circle
            cx="50"
            cy="50"
            r="45"
            fill="none"
            stroke="currentColor"
            stroke-width="8"
            stroke-dasharray="282.6"
            :stroke-dashoffset="282.6 - (282.6 * satisfaction.percentage) / 100"
            stroke-linecap="round"
            class="text-green-500 transition-all duration-500"
          />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
          <span class="text-xl font-bold text-foreground">{{ satisfaction.percentage }}%</span>
        </div>
      </div>
    </div>
  </div>
</template>
