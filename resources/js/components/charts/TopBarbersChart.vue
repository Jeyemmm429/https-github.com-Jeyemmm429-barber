<script setup lang="ts">
import { Bar } from 'vue-chartjs';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend,
} from 'chart.js';
import { computed } from 'vue';
import { getChartColors } from '@/lib/chartColors';
import type { TopBarbersData } from '@/types/dashboard';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

interface Props {
  data: TopBarbersData[];
  title?: string;
}

const props = withDefaults(defineProps<Props>(), {
  title: 'Top Barbers by Appointments',
});

const colors = getChartColors();

const chartData = computed(() => ({
  labels: props.data.map((item) => item.name),
  datasets: [
    {
      label: 'Total Appointments',
      data: props.data.map((item) => item.appointmentCount),
      backgroundColor: [
        colors.primary,
        '#3b82f6',
        '#0ea5e9',
        '#06b6d4',
        '#14b8a6',
      ].slice(0, props.data.length),
      borderRadius: 6,
      hoverBackgroundColor: colors.secondary,
    },
  ],
}));

const chartOptions = computed(() => ({
  indexAxis: 'y' as const,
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
      callbacks: {
        label(context: any) {
          return `Appointments: ${context.parsed.x}`;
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
        beginAtZero: true,
      },
    },
    y: {
      grid: {
        drawBorder: false,
        display: false,
      },
      ticks: {
        color: colors.textSecondary,
        font: {
          size: 11,
          weight: 'bold' as const,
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
      <Bar :data="chartData" :options="chartOptions" />
    </div>
    <div v-else class="flex items-center justify-center rounded-lg border border-dashed border-border/50 bg-gradient-to-b from-slate-50 to-white p-12 dark:from-slate-900 dark:to-slate-950">
      <p class="text-center text-sm text-muted-foreground">No barber data available</p>
    </div>
  </div>
</template>
