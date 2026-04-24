<script setup lang="ts">
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { BarChart3, Calendar, Users, TrendingUp, Award } from 'lucide-vue-next';
import AppointmentTrendChart from '@/components/charts/AppointmentTrendChart.vue';
import StatusBreakdownChart from '@/components/charts/StatusBreakdownChart.vue';
import RevenueTrendChart from '@/components/charts/RevenueTrendChart.vue';
import PeakHoursChart from '@/components/charts/PeakHoursChart.vue';
import SatisfactionGauge from '@/components/charts/SatisfactionGauge.vue';
import type { BarberDashboardProps } from '@/types/dashboard';

const page = usePage();
const props = computed(() => page.props as unknown as BarberDashboardProps);
</script>

<template>
    <Head title="Barber Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <!-- Statistics Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <!-- This Week Total -->
            <div class="group relative overflow-hidden rounded-xl border border-blue-200/50 bg-gradient-to-br from-blue-50 to-blue-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-blue-300 dark:border-blue-900/50 dark:from-blue-950 dark:to-blue-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-400/0 to-blue-600/0 group-hover:from-blue-400/5 group-hover:to-blue-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">This Week</p>
                        <p class="mt-2 text-3xl font-bold text-foreground">{{ props.weeklyStats?.total ?? 0 }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">Total Appointments</p>
                    </div>
                    <Calendar class="h-8 w-8 text-blue-500/60 transition-colors group-hover:text-blue-600" />
                </div>
            </div>

            <!-- This Week Customers -->
            <div class="group relative overflow-hidden rounded-xl border border-purple-200/50 bg-gradient-to-br from-purple-50 to-purple-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-purple-300 dark:border-purple-900/50 dark:from-purple-950 dark:to-purple-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-400/0 to-purple-600/0 group-hover:from-purple-400/5 group-hover:to-purple-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">This Week</p>
                        <p class="mt-2 text-3xl font-bold text-foreground">{{ props.weeklyStats?.unique_customers ?? 0 }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">Unique Customers</p>
                    </div>
                    <Users class="h-8 w-8 text-purple-500/60 transition-colors group-hover:text-purple-600" />
                </div>
            </div>

            <!-- This Month Total -->
            <div class="group relative overflow-hidden rounded-xl border border-green-200/50 bg-gradient-to-br from-green-50 to-green-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-green-300 dark:border-green-900/50 dark:from-green-950 dark:to-green-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-green-400/0 to-green-600/0 group-hover:from-green-400/5 group-hover:to-green-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">This Month</p>
                        <p class="mt-2 text-3xl font-bold text-foreground">{{ props.monthlyStats?.total ?? 0 }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">Total Appointments</p>
                    </div>
                    <BarChart3 class="h-8 w-8 text-green-500/60 transition-colors group-hover:text-green-600" />
                </div>
            </div>

            <!-- This Month Customers -->
            <div class="group relative overflow-hidden rounded-xl border border-orange-200/50 bg-gradient-to-br from-orange-50 to-orange-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-orange-300 dark:border-orange-900/50 dark:from-orange-950 dark:to-orange-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-400/0 to-orange-600/0 group-hover:from-orange-400/5 group-hover:to-orange-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">This Month</p>
                        <p class="mt-2 text-3xl font-bold text-foreground">{{ props.monthlyStats?.unique_customers ?? 0 }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">Unique Customers</p>
                    </div>
                    <TrendingUp class="h-8 w-8 text-orange-500/60 transition-colors group-hover:text-orange-600" />
                </div>
            </div>
        </div>

        <!-- Satisfaction Gauge -->
        <div class="rounded-xl border border-border/50 bg-background/50 shadow-sm backdrop-blur-sm">
            <SatisfactionGauge :satisfaction="props.satisfaction" />
        </div>

        <!-- Charts Grid -->
        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Appointment Trend Chart -->
            <div class="rounded-xl border border-border/50 bg-background/50 p-6 shadow-sm backdrop-blur-sm">
                <AppointmentTrendChart :data="props.appointmentTrend" title="Your Appointments - Last 30 Days" />
            </div>

            <!-- Status Breakdown Chart -->
            <div class="rounded-xl border border-border/50 bg-background/50 p-6 shadow-sm backdrop-blur-sm">
                <StatusBreakdownChart :data="props.statusBreakdown" />
            </div>
        </div>

        <!-- Peak Hours Chart -->
        <div class="rounded-xl border border-border/50 bg-background/50 p-6 shadow-sm backdrop-blur-sm">
            <PeakHoursChart :data="props.peakHours" />
        </div>

        <!-- Revenue Trend Chart -->
        <div class="rounded-xl border border-border/50 bg-background/50 p-6 shadow-sm backdrop-blur-sm">
            <RevenueTrendChart :data="props.revenueTrend" title="Your Revenue Trend - Last 30 Days" />
        </div>
    </div>
</template>
