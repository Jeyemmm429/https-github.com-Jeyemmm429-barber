<script setup lang="ts">
import { Line } from 'vue-chartjs';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler,
} from 'chart.js';
import { computed } from 'vue';
import { getChartColors } from '@/lib/chartColors';
import type { RevenueTrendData } from '@/types/dashboard';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler
);

interface Props {
  data: RevenueTrendData[];
  title?: string;
}

const props = withDefaults(defineProps<Props>(), {
  title: 'Revenue Trend - Last 30 Days',
});

const colors = getChartColors();

const chartData = computed(() => ({
  labels: props.data.map((item) => item.date),
  datasets: [
    {
      label: 'Revenue ($)',
      data: props.data.map((item) => item.revenue),
      borderColor: colors.success,
      backgroundColor: `${colors.success}15`,
      tension: 0.4,
      fill: true,
      pointRadius: 5,
      pointBackgroundColor: colors.success,
      pointBorderColor: '#fff',
      pointBorderWidth: 2,
      pointHoverRadius: 7,
    },
  ],
}));

const chartOptions = computed(() => ({
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: {
      display: true,
      position: 'top' as const,
      labels: {
        usePointStyle: true,
        padding: 12,
        font: {
          size: 12,
          family: 'system-ui, -apple-system, sans-serif',
        },
        color: colors.text,
      },
    },
    tooltip: {
      backgroundColor: 'rgba(0, 0, 0, 0.8)',
      padding: 12,
      titleFont: {
        size: 12,
        weight: 'bold' as const,
      },
      bodyFont: {
        size: 11,
      },
      cornerRadius: 4,
      callbacks: {
        label(context: any) {
          return `Revenue: $${context.parsed.y}`;
        },
      },
    },
  },
  scales: {
    x: {
      grid: {
        drawBorder: false,
        color: colors.border,
      },
      ticks: {
        color: colors.textSecondary,
        font: {
          size: 11,
        },
      },
    },
    y: {
      grid: {
        color: colors.border,
        drawBorder: false,
      },
      ticks: {
        color: colors.textSecondary,
        font: {
          size: 11,
        },
        beginAtZero: true,
        callback(value: any) {
          return `$${value}`;
        },
      },
    },
  },
}));
</script>

<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h3 class="text-lg font-semibold text-foreground">{{ title }}</h3>
    </div>
    <div v-if="data.length > 0" class="rounded-lg border border-border/50 bg-gradient-to-b from-slate-50 to-white p-6 shadow-sm dark:from-slate-900 dark:to-slate-950">
      <Line :data="chartData" :options="chartOptions" />
    </div>
    <div v-else class="flex items-center justify-center rounded-lg border border-dashed border-border/50 bg-gradient-to-b from-slate-50 to-white p-12 dark:from-slate-900 dark:to-slate-950">
      <p class="text-center text-sm text-muted-foreground">No revenue data available</p>
    </div>
  </div>
</template>
