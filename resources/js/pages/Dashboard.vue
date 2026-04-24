<script setup lang="ts">
import { computed } from 'vue';
import { Form, Head, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Calendar, Clock, User } from 'lucide-vue-next';
import type { Appointment } from '@/types/appointments';
import { dashboard } from '@/routes';

const page = usePage();

type Props = {
    upcomingAppointments?: Appointment[];
};

const props = computed(() => page.props as Props);
const upcomingAppointments = computed(() => props.value.upcomingAppointments ?? []);
const nextAppointment = computed(() => upcomingAppointments.value[0] ?? null);

const appointmentCount = computed(() => upcomingAppointments.value.length);

const uniqueBarbers = computed(() => {
    const barberSet = new Set(upcomingAppointments.value.map((apt) => apt.barber.id));
    return barberSet.size;
});

const formattedDate = (dateValue: string): string => {
    return new Date(dateValue).toLocaleDateString(undefined, {
        weekday: 'long',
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

const getStatusColor = (status?: string) => {
    const statusStr = status?.toLowerCase() || 'booked';
    switch (statusStr) {
        case 'completed':
            return 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
        case 'cancelled':
            return 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
        case 'pending':
            return 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400';
        default:
            return 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
    }
};
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <!-- Page Header -->
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-3xl font-bold">Welcome Back</h1>
                <p class="text-sm text-muted-foreground">
                    Here's your appointment overview for this week.
                </p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid gap-4 md:grid-cols-3">
            <!-- Upcoming Appointments -->
            <div class="group relative overflow-hidden rounded-xl border border-blue-200/50 bg-gradient-to-br from-blue-50 to-blue-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-blue-300 dark:border-blue-900/50 dark:from-blue-950 dark:to-blue-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-400/0 to-blue-600/0 group-hover:from-blue-400/5 group-hover:to-blue-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">This Week</p>
                        <p class="mt-2 text-3xl font-bold text-foreground">{{ appointmentCount }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">Upcoming Appointments</p>
                    </div>
                    <Calendar class="h-8 w-8 text-blue-500/60 transition-colors group-hover:text-blue-600" />
                </div>
            </div>

            <!-- Barbers -->
            <div class="group relative overflow-hidden rounded-xl border border-purple-200/50 bg-gradient-to-br from-purple-50 to-purple-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-purple-300 dark:border-purple-900/50 dark:from-purple-950 dark:to-purple-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-400/0 to-purple-600/0 group-hover:from-purple-400/5 group-hover:to-purple-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Scheduled With</p>
                        <p class="mt-2 text-3xl font-bold text-foreground">{{ uniqueBarbers }}</p>
                        <p class="mt-1 text-xs text-muted-foreground">{{ uniqueBarbers === 1 ? 'Barber' : 'Barbers' }}</p>
                    </div>
                    <User class="h-8 w-8 text-purple-500/60 transition-colors group-hover:text-purple-600" />
                </div>
            </div>

            <!-- Next Appointment -->
            <div class="group relative overflow-hidden rounded-xl border border-green-200/50 bg-gradient-to-br from-green-50 to-green-100/50 p-6 shadow-sm transition-all hover:shadow-lg hover:border-green-300 dark:border-green-900/50 dark:from-green-950 dark:to-green-900/50">
                <div class="absolute inset-0 bg-gradient-to-br from-green-400/0 to-green-600/0 group-hover:from-green-400/5 group-hover:to-green-600/5 transition-all" />
                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Next Appointment</p>
                        <p class="mt-2 text-lg font-bold text-foreground">
                            {{ nextAppointment ? formattedDate(nextAppointment.appointment_date) : 'None' }}
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ nextAppointment ? formattedTime(nextAppointment.start_time) : 'No bookings' }}
                        </p>
                    </div>
                    <Clock class="h-8 w-8 text-green-500/60 transition-colors group-hover:text-green-600" />
                </div>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">Upcoming Appointments</h2>
            </div>

            <div v-if="appointmentCount === 0" class="rounded-xl border border-dashed border-border/80 bg-background/50 p-8 text-center">
                <Calendar class="mx-auto mb-3 h-12 w-12 text-muted-foreground/40" />
                <p class="text-sm font-medium text-muted-foreground">No scheduled appointments</p>
                <p class="mt-1 text-xs text-muted-foreground">Book a new appointment to get started</p>
                <Button asChild class="mt-4" variant="outline">
                    <a href="/scheduling">Schedule Now</a>
                </Button>
            </div>

            <div v-else class="space-y-3">
                <div
                    v-for="appointment in upcomingAppointments"
                    :key="appointment.id"
                    class="group relative overflow-hidden rounded-lg border border-border/60 bg-card/50 p-4 shadow-sm transition-all hover:shadow-md hover:border-border/100 dark:bg-slate-900/50"
                >
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/0 to-blue-600/0 group-hover:from-blue-500/5 group-hover:to-blue-600/5 transition-all" />
                    <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="rounded-lg bg-blue-100/20 p-3 dark:bg-blue-900/20">
                                <Calendar class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                            </div>
                            <div class="space-y-1">
                                <p class="font-semibold text-foreground">
                                    {{ formattedDate(appointment.appointment_date) }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    {{ formattedTime(appointment.start_time) }} • with {{ appointment.barber.name }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span :class="`rounded-full px-3 py-1 text-xs font-semibold ${getStatusColor(appointment.status)}`">
                                {{ appointment.status ?? 'booked' }}
                            </span>
                            <Form v-if="appointment.status !== 'completed'" :action="`/appointments/${appointment.id}`" method="delete">
                                <Button type="submit" variant="ghost" size="sm" class="text-destructive hover:bg-destructive/10">
                                    Cancel
                                </Button>
                            </Form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
