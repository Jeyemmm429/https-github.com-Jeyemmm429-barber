<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import { BarChart3, Users, Calendar, CheckCircle2, XCircle } from 'lucide-vue-next';

const page = usePage();

type AppointmentRecord = {
    id: number;
    customer_name: string;
    customer_email: string;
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
    dayOffCandidates: Array<{
        value: string;
        label: string;
        hasAppointments: boolean;
    }>;
    dayOffs: Array<{
        id: number;
        day_off_date: string;
    }>;
    fixedDayOffLabel: string;
    weeklyStats: Stats;
    monthlyStats: Stats;
};

const props = computed(() => page.props as unknown as Props);

// State for loading and error handling
const loadingAppointmentId = ref<number | null>(null);
const loadingDayOffDate = ref<string | null>(null);
const successMessage = ref<string>('');
const errorMessage = ref<string>('');
const appointments = ref<AppointmentRecord[]>([]);
const dayOffs = ref<Props['dayOffs']>([]);

// Initialize and watch appointments from props
watch(
    () => props.value.appointments,
    (newAppointments) => {
        appointments.value = [...newAppointments];
    },
    { immediate: true }
);

watch(
    () => props.value.dayOffs,
    (newDayOffs) => {
        dayOffs.value = [...newDayOffs];
    },
    { immediate: true }
);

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

const dayOffIdByDate = computed(() => new Map(dayOffs.value.map((dayOff) => [dayOff.day_off_date, dayOff.id])));

const manageDayOff = async (candidate: Props['dayOffCandidates'][number]) => {
    if (candidate.hasAppointments) {
        return;
    }

    loadingDayOffDate.value = candidate.value;
    errorMessage.value = '';
    successMessage.value = '';

    const existingDayOffId = dayOffIdByDate.value.get(candidate.value);
    const url = existingDayOffId ? `/barber/day-offs/${existingDayOffId}` : '/barber/day-offs';
    const method = existingDayOffId ? 'DELETE' : 'POST';

    try {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
            },
            body: existingDayOffId ? undefined : JSON.stringify({ day_off_date: candidate.value }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || `Failed to update day off (${response.status})`);
        }

        if (existingDayOffId) {
            dayOffs.value = dayOffs.value.filter((dayOff) => dayOff.id !== existingDayOffId);
        } else {
            dayOffs.value = [...dayOffs.value, data.dayOff];
        }

        successMessage.value = data.message;
        setTimeout(() => {
            successMessage.value = '';
        }, 3000);
    } catch (error) {
        errorMessage.value = error instanceof Error ? error.message : 'An error occurred';
        setTimeout(() => {
            errorMessage.value = '';
        }, 3000);
    } finally {
        loadingDayOffDate.value = null;
    }
};

const updateAppointmentStatus = async (appointmentId: number, status: 'completed' | 'canceled') => {
    loadingAppointmentId.value = appointmentId;
    errorMessage.value = '';
    successMessage.value = '';

    try {
        const response = await fetch(
            `/barber/records/${appointmentId}/status`,
            {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
                },
                body: JSON.stringify({ status }),
            }
        );

        if (!response.ok) {
            const data = await response.json();
            throw new Error(data.message || `Failed to update appointment status (${response.status})`);
        }

        const data = await response.json();

        // Update local appointment status
        const appointmentIndex = appointments.value.findIndex(a => a.id === appointmentId);
        if (appointmentIndex !== -1) {
            appointments.value[appointmentIndex].status = status;
        }

        successMessage.value = `Appointment marked as ${status}!`;
        setTimeout(() => {
            successMessage.value = '';
        }, 3000);
    } catch (error) {
        errorMessage.value = error instanceof Error ? error.message : 'An error occurred';
        setTimeout(() => {
            errorMessage.value = '';
        }, 3000);
    } finally {
        loadingAppointmentId.value = null;
    }
};

const getStatusBadgeClass = (status: string) => {
    switch (status) {
        case 'completed':
            return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400';
        case 'canceled':
            return 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400';
        default:
            return 'bg-primary/10 text-primary';
    }
};
</script>

<template>
    <Head title="My Appointments" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <!-- Success/Error Messages -->
        <div v-if="successMessage" class="rounded-lg bg-green-50 p-4 text-sm text-green-800 dark:bg-green-900/20 dark:text-green-400">
            {{ successMessage }}
        </div>
        <div v-if="errorMessage" class="rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-red-900/20 dark:text-red-400">
            {{ errorMessage }}
        </div>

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
                    <h1 class="text-2xl font-semibold">This Week's Appointments</h1>
                    <p class="text-sm text-muted-foreground">
                        Your scheduled bookings.
                    </p>
                </div>
            </div>

            <div class="space-y-4 rounded-xl border border-border/60 bg-card/40 p-4">
                <div>
                    <h2 class="text-lg font-semibold">Day Off</h2>
                    <p class="text-sm text-muted-foreground">
                        Mark a future date as unavailable for new bookings.
                    </p>
                    <p class="mt-1 text-xs text-muted-foreground">{{ props.fixedDayOffLabel }}</p>
                </div>

                <div v-if="props.dayOffCandidates.length === 0" class="rounded-lg border border-dashed border-border p-4 text-sm text-muted-foreground">
                    No remaining non-Tuesday dates are available to manage this week.
                </div>

                <div v-else class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                    <div
                        v-for="candidate in props.dayOffCandidates"
                        :key="candidate.value"
                        class="rounded-lg border border-border/60 bg-background/70 p-4"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-medium">{{ candidate.label }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ candidate.hasAppointments ? 'Has existing appointments' : 'Available to mark as day off' }}
                                </p>
                            </div>
                            <button
                                type="button"
                                :disabled="candidate.hasAppointments || loadingDayOffDate === candidate.value"
                                class="inline-flex min-w-32 items-center justify-center rounded-md px-3 py-2 text-xs font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50"
                                :class="dayOffIdByDate.has(candidate.value)
                                    ? 'bg-slate-900 text-white hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-slate-200'
                                    : 'bg-blue-600 text-white hover:bg-blue-700'"
                                @click="manageDayOff(candidate)"
                            >
                                {{
                                    loadingDayOffDate === candidate.value
                                        ? 'Saving...'
                                        : candidate.hasAppointments
                                            ? 'Unavailable'
                                            : dayOffIdByDate.has(candidate.value)
                                                ? 'Remove Day Off'
                                                : 'Mark Day Off'
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div v-if="appointments.length === 0" class="rounded-2xl border border-dashed border-border p-6 text-sm text-muted-foreground">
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
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                                <th class="px-4 py-3 text-left font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="appointment in appointments"
                                :key="appointment.id"
                                class="border-b border-border last:border-b-0 hover:bg-muted/30"
                            >
                                <td class="px-4 py-3">{{ appointment.customer_name }}</td>
                                <td class="px-4 py-3 text-muted-foreground">{{ appointment.customer_email }}</td>
                                <td class="px-4 py-3">{{ formattedDate(appointment.appointment_date) }}</td>
                                <td class="px-4 py-3 font-medium">{{ formattedTime(appointment.start_time) }}</td>
                                <td class="px-4 py-3">
                                    <span :class="`rounded-full px-2.5 py-1 text-xs font-medium ${getStatusBadgeClass(appointment.status)}`">
                                        {{ appointment.status ?? 'booked' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div v-if="appointment.status === 'booked'" class="flex gap-2">
                                        <button
                                            @click="updateAppointmentStatus(appointment.id, 'completed')"
                                            :disabled="loadingAppointmentId === appointment.id"
                                            class="inline-flex items-center gap-1 rounded bg-green-600 px-2.5 py-1 text-xs font-medium text-white transition-colors hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
                                        >
                                            <CheckCircle2 v-if="loadingAppointmentId !== appointment.id" class="h-3.5 w-3.5" />
                                            <span v-if="loadingAppointmentId === appointment.id" class="text-xs">Loading...</span>
                                            <span v-else>Complete</span>
                                        </button>
                                        <button
                                            @click="updateAppointmentStatus(appointment.id, 'canceled')"
                                            :disabled="loadingAppointmentId === appointment.id"
                                            class="inline-flex items-center gap-1 rounded bg-red-600 px-2.5 py-1 text-xs font-medium text-white transition-colors hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
                                        >
                                            <XCircle v-if="loadingAppointmentId !== appointment.id" class="h-3.5 w-3.5" />
                                            <span v-if="loadingAppointmentId === appointment.id" class="text-xs">Loading...</span>
                                            <span v-else>Cancel</span>
                                        </button>
                                    </div>
                                    <div v-else class="text-xs text-muted-foreground">
                                        —
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
