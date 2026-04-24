<script setup lang="ts">
import { computed, watch } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Calendar, Clock, User, CheckCircle2 } from 'lucide-vue-next';
import type { Appointment, Barber, ScheduleDay } from '@/types/appointments';

const page = usePage();

type Props = {
    barbers: Barber[];
    days: ScheduleDay[];
    appointments: Appointment[];
    barberDayOffDates: Record<number, string[]>;
    isAdminOrBarber: boolean;
};

const props = computed(() => page.props as unknown as Props || {
    barbers: [],
    days: [],
    appointments: [],
    barberDayOffDates: {},
    isAdminOrBarber: false,
});

const form = useForm({
    barber_id: props.value?.barbers?.length ? props.value.barbers[0].id : null,
    appointment_date: props.value?.days?.length ? props.value.days[0].value : '',
    start_time: '',
});

const selectedAppointments = computed(() => {
    if (!props.value?.appointments) return [];
    // For both admin and customers, filter by selected barber and date for time slot availability
    return props.value.appointments.filter(
        (appointment) =>
            appointment.barber.id === Number(form.barber_id)
            && appointment.appointment_date === form.appointment_date,
    );
});

const availableDays = computed(() => {
    const selectedBarberId = Number(form.barber_id);
    const barberDayOffDates = props.value?.barberDayOffDates?.[selectedBarberId] ?? [];

    return (props.value?.days ?? []).filter((day) => !barberDayOffDates.includes(day.value));
});

// Separate computed for displaying in "Your Appointments" list
const appointmentsToDisplay = computed(() => {
    // Customers: only their own appointments
    // Admin/Barber: all appointments for the week
    if (props.value?.isAdminOrBarber) {
        return props.value?.appointments || [];
    }
    return (props.value?.appointments || []).filter(
        (appointment) => appointment.user_id === page.props.auth.user?.id,
    );
});

const bookedTimes = computed(() => selectedAppointments.value.map((appointment) => appointment.start_time));

const isSelectedTimeBooked = computed(() => {
    return !!form.start_time && bookedTimes.value.includes(form.start_time);
});

const allTimes = [
    '10:00',
    '10:40',
    '11:20',
    '12:00',
    '13:00',
    '13:40',
    '14:20',
    '15:00',
    '15:40',
    '16:20',
    '17:00',
    '17:40',
];

const availableSlotsCount = computed(() => allTimes.length - bookedTimes.value.length);

const isTimeBooked = (time: string): boolean => bookedTimes.value.includes(time);
const isTimeSelectable = (time: string): boolean => !isTimeBooked(time);

const syncSelectedTimeState = () => {
    if (form.start_time && isTimeBooked(form.start_time)) {
        form.start_time = '';
        form.clearErrors('start_time');
    }
};

const formatTime = (time: string): string => {
    const [hours, minutes] = time.split(':').map(Number);
    const period = hours >= 12 ? 'PM' : 'AM';
    const displayHours = hours % 12 || 12;
    return `${displayHours}:${String(minutes).padStart(2, '0')} ${period}`;
};

const formatDate = (date: string): string => {
    return new Date(date).toLocaleDateString(undefined, {
        weekday: 'long',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

watch([
    () => form.barber_id,
    () => form.appointment_date,
], () => {
    form.start_time = '';
    form.clearErrors('start_time');
});

watch(
    [() => form.barber_id, availableDays],
    () => {
        const nextAvailableDate = availableDays.value[0]?.value ?? '';

        if (!availableDays.value.some((day) => day.value === form.appointment_date)) {
            form.appointment_date = nextAvailableDate;
        }

        form.start_time = '';
        form.clearErrors('appointment_date', 'start_time');
    },
    { immediate: true },
);

watch([
    () => form.start_time,
    bookedTimes,
], () => {
    syncSelectedTimeState();
}, { immediate: true });
</script>

<template>
    <Head title="Schedule an appointment" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
        <!-- Page Header -->
        <div>
            <h1 class="text-3xl font-bold">Book an Appointment</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Schedule a 40-minute appointment with your preferred barber
            </p>
        </div>

        <!-- Error Message -->
        <div v-if="(props.days || []).length === 0" class="rounded-xl border border-destructive/50 bg-destructive/10 p-4 text-sm text-destructive">
            ⚠️ There are no remaining future days available this week. Scheduling opens again next week.
        </div>

        <!-- Booking Form -->
        <form @submit.prevent="form.post('/appointments')" class="space-y-6">
            <!-- Barber Selection -->
            <div class="space-y-3">
                <Label class="text-base font-semibold">Choose a Barber</Label>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <label
                        v-for="barber in (props.barbers || [])"
                        :key="barber.id"
                        class="group relative cursor-pointer"
                    >
                        <input
                            class="sr-only"
                            type="radio"
                            name="barber_id"
                            :value="barber.id"
                            v-model="form.barber_id"
                        />
                        <div
                            class="rounded-lg border border-border/60 bg-card/50 p-4 transition-all group-hover:shadow-md"
                            :class="{
                                'border-blue-500 bg-blue-50/50 shadow-md dark:bg-blue-900/20': form.barber_id === barber.id,
                            }"
                        >
                            <div class="flex items-center gap-3">
                                <div class="rounded-full bg-blue-100 p-2 dark:bg-blue-900/30">
                                    <User class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                </div>
                                <div>
                                    <p class="font-semibold text-foreground">{{ barber.name }}</p>
                                    <p class="text-xs text-muted-foreground">Available today</p>
                                </div>
                                <CheckCircle2
                                    v-if="form.barber_id === barber.id"
                                    class="ml-auto h-5 w-5 text-blue-600 dark:text-blue-400"
                                />
                            </div>
                        </div>
                    </label>
                </div>
                <p v-if="form.errors.barber_id" class="text-sm text-destructive">{{ form.errors.barber_id }}</p>
            </div>

            <!-- Date Selection -->
            <div class="space-y-3">
                <Label class="text-base font-semibold">Pick a Date</Label>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label
                        v-for="day in availableDays"
                        :key="day.value"
                        class="group relative cursor-pointer"
                    >
                        <input
                            class="sr-only"
                            type="radio"
                            name="appointment_date"
                            :value="day.value"
                            v-model="form.appointment_date"
                        />
                        <div
                            class="rounded-lg border border-border/60 bg-card/50 p-4 transition-all group-hover:shadow-md"
                            :class="{
                                'border-blue-500 bg-blue-50/50 shadow-md dark:bg-blue-900/20': form.appointment_date === day.value,
                            }"
                        >
                            <div class="flex items-center gap-3">
                                <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900/30">
                                    <Calendar class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-foreground">{{ day.label }}</p>
                                </div>
                                <CheckCircle2
                                    v-if="form.appointment_date === day.value"
                                    class="h-5 w-5 text-blue-600 dark:text-blue-400"
                                />
                            </div>
                        </div>
                    </label>
                </div>
                <p v-if="(props.days || []).length > 0 && availableDays.length === 0" class="text-sm text-muted-foreground">
                    This barber is unavailable for the remaining bookable days this week.
                </p>
                <p v-if="form.errors.appointment_date" class="text-sm text-destructive">{{ form.errors.appointment_date }}</p>
            </div>

            <!-- Time Slot Selection -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <Label class="text-base font-semibold">Choose a Time Slot</Label>
                    <span class="text-xs text-muted-foreground">40-minute session</span>
                </div>

                <div class="grid gap-2 sm:grid-cols-3 lg:grid-cols-4">
                    <label
                        v-for="time in allTimes"
                        :key="time"
                        class="group relative"
                        :class="isTimeSelectable(time) ? 'cursor-pointer' : 'cursor-not-allowed'"
                    >
                        <input
                            class="sr-only"
                            type="radio"
                            name="start_time"
                            :value="time"
                            v-model="form.start_time"
                            :disabled="isTimeBooked(time)"
                        />
                        <div
                            class="rounded-lg border border-border/60 bg-card/50 p-3 text-center transition-all dark:bg-slate-900/50"
                            :class="{
                                'group-hover:shadow-md': isTimeSelectable(time),
                                'border-green-500 bg-green-50/50 shadow-md dark:bg-green-900/20': form.start_time === time && isTimeSelectable(time),
                                'cursor-not-allowed border-border/40 bg-muted/40 text-muted-foreground opacity-60 dark:bg-slate-900/30': isTimeBooked(time),
                            }"
                        >
                            <p
                                class="text-sm font-semibold"
                                :class="isTimeBooked(time) ? 'text-muted-foreground' : 'text-foreground'"
                            >
                                {{ formatTime(time) }}
                            </p>
                            <p
                                v-if="form.start_time === time && isTimeSelectable(time)"
                                class="mt-1 text-xs font-medium text-green-600 dark:text-green-400"
                            >
                                Selected
                            </p>
                        </div>
                    </label>
                </div>
                <p v-if="form.errors.start_time && !isSelectedTimeBooked" class="text-sm text-destructive">{{ form.errors.start_time }}</p>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center gap-3 pt-4">
                <Button
                    type="submit"
                    size="lg"
                    class="gap-2"
                    :disabled="form.processing || availableSlotsCount === 0 || availableDays.length === 0 || (props.days || []).length === 0 || !form.start_time || isSelectedTimeBooked"
                >
                    <CheckCircle2 v-if="!form.processing" class="h-5 w-5" />
                    {{ form.processing ? 'Booking...' : 'Confirm Appointment' }}
                </Button>
                <span class="text-xs text-muted-foreground">
                    {{ availableSlotsCount }} slots available
                </span>
            </div>
        </form>

        <!-- Appointments List -->
        <div v-if="appointmentsToDisplay.length > 0" class="space-y-4 pt-6 border-t border-border/50">
            <div>
                <h2 class="text-xl font-bold">
                    {{ props.isAdminOrBarber ? 'All Appointments' : 'Your Appointments' }}
                </h2>
                <p class="text-sm text-muted-foreground">
                    {{ props.isAdminOrBarber ? 'All appointments for the current week' : 'Your booked appointments for this week' }}
                </p>
            </div>

            <div class="grid gap-3">
                <div
                    v-for="appointment in appointmentsToDisplay"
                    :key="`${appointment.barber.id}-${appointment.appointment_date}-${appointment.start_time}`"
                    class="group relative overflow-hidden rounded-lg border border-border/60 bg-card/50 p-4 transition-all hover:shadow-md dark:bg-slate-900/50"
                >
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/0 to-blue-600/0 group-hover:from-blue-500/5 group-hover:to-blue-600/5 transition-all" />
                    <div class="relative flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="rounded-lg bg-blue-100 p-2 dark:bg-blue-900/30">
                                <Clock class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                            </div>
                            <div>
                                <p class="font-semibold text-foreground">{{ appointment.barber.name }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ formatDate(appointment.appointment_date) }} at {{ formatTime(appointment.start_time) }}
                                </p>
                            </div>
                        </div>
                        <span
                            class="rounded-full px-3 py-1 text-xs font-semibold"
                            :class="{
                                'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400': appointment.status === 'completed',
                                'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400': appointment.status === 'booked' || !appointment.status,
                                'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400': appointment.status === 'cancelled',
                            }"
                        >
                            {{ appointment.status ?? 'booked' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
