<script setup lang="ts">
import { Doughnut } from 'vue-chartjs';
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from 'chart.js';
import { computed } from 'vue';
import { getChartColors } from '@/lib/chartColors';
import type { StatusBreakdownData } from '@/types/dashboard';

ChartJS.register(ArcElement, Tooltip, Legend);

interface Props {
  data: StatusBreakdownData[];
  title?: string;
}

const props = withDefaults(defineProps<Props>(), {
  title: 'Status Breakdown',
});

const colors = getChartColors();

const statusColors = {
  completed: colors.success,
  booked: colors.info,
  pending: colors.warning,
  cancelled: colors.danger,
};

const chartData = computed(() => ({
  labels: props.data.map((item) => `${item.status} (${item.percentage}%)`),
  datasets: [
    {
      label: 'Appointments',
      data: props.data.map((item) => item.count),
      backgroundColor: props.data.map((item) => statusColors[item.status as keyof typeof statusColors] || colors.primary),
      borderColor: '#fff',
      borderWidth: 2,
      hoverOffset: 10,
    },
  ],
}));

const chartOptions = computed(() => ({
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: {
      position: 'bottom' as const,
      labels: {
        usePointStyle: true,
        padding: 15,
        font: {
          size: 11,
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
          const label = context.label || '';
          const value = context.parsed || 0;
          return `${label}: ${value}`;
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
      <Doughnut :data="chartData" :options="chartOptions" />
    </div>
    <div v-else class="flex items-center justify-center rounded-lg border border-dashed border-border/50 bg-gradient-to-b from-slate-50 to-white p-12 dark:from-slate-900 dark:to-slate-950">
      <p class="text-center text-sm text-muted-foreground">No status data available</p>
    </div>
  </div>
</template>
