<script setup lang="ts">
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { BarChart3, Users, Calendar } from 'lucide-vue-next';

const page = usePage();

type AppointmentRecord = {
    id: number;
    user_name: string;
    user_email: string;
    barber_name: string;
    appointment_date: string;
    start_time: string;
    status: string;
};

type Stats = {
    total: number;
    unique_customers: number;
};

type Props = {
    appointments: AppointmentRecord[];
    weeklyStats: Stats;
    monthlyStats: Stats;
};

const props = computed(() => page.props as unknown as Props);

const formattedDate = (dateValue: string): string => {
    return new Date(dateValue).toLocaleDateString(undefined, {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
    });
};

const formattedTime = (time: string): string => {
    const [hours, minutes] = time.split(':').map(Number);
    const period = hours >= 12 ? 'PM' : 'AM';
    const displayHours = hours % 12 || 12;
    return `${displayHours}:${String(minutes).padStart(2, '0')} ${period}`;
};
</script>

<template>
    <Head title="Records" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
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
                    <Users class="h-8 w-8 text-orange-500/60 transition-colors group-hover:text-orange-600" />
                </div>
            </div>
        </div>

        <!-- Appointments Table -->
        <div class="space-y-6 rounded-xl border border-sidebar-border/70 bg-background/80 p-6 shadow-sm dark:border-sidebar-border dark:bg-slate-950/70">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold">Appointment Records</h1>
                    <p class="text-sm text-muted-foreground">
                        View all customer appointments for this week.
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                <div v-if="props.appointments.length === 0" class="rounded-2xl border border-dashed border-border p-6 text-sm text-muted-foreground">
                    No appointments scheduled for this week.
                </div>

                <div v-else class="overflow-x-auto rounded-lg border border-border">
                    <table class="w-full text-sm">
                        <thead class="border-b border-border bg-muted/50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Customer</th>
                                <th class="px-4 py-3 text-left font-semibold">Email</th>
                                <th class="px-4 py-3 text-left font-semibold">Date</th>
                                <th class="px-4 py-3 text-left font-semibold">Time</th>
                                <th class="px-4 py-3 text-left font-semibold">Barber</th>
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="appointment in props.appointments"
                                :key="appointment.id"
                                class="border-b border-border last:border-b-0 hover:bg-muted/30"
                            >
                                <td class="px-4 py-3">{{ appointment.user_name }}</td>
                                <td class="px-4 py-3 text-muted-foreground">{{ appointment.user_email }}</td>
                                <td class="px-4 py-3">{{ formattedDate(appointment.appointment_date) }}</td>
                                <td class="px-4 py-3 font-medium">{{ formattedTime(appointment.start_time) }}</td>
                                <td class="px-4 py-3">{{ appointment.barber_name }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-primary/10 px-2.5 py-1 text-xs font-medium text-primary">
                                        {{ appointment.status ?? 'booked' }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
