<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\BarberDayOff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();
        $tomorrow = $today->copy()->addDay();

        $days = [];
        for ($date = $tomorrow; $date->lte($endOfWeek); $date->addDay()) {
            if ($date->isTuesday()) {
                continue;
            }

            $days[] = [
                'value' => $date->format('Y-m-d'),
                'label' => $date->format('l, M j'),
            ];
        }

        $user = $request->user();
        $isAdminOrBarber = $user->hasRole(['admin', 'barber']);

        // Fetch all appointments for time slot availability checking
        // (customers need to see all bookings to know which times are available)
        $appointments = Appointment::with('barber')
            ->whereBetween('appointment_date', [$tomorrow->toDateString(), $endOfWeek->toDateString()])
            ->get()
            ->map(fn (Appointment $appointment) => [
                'barber' => [
                    'id' => $appointment->barber->id,
                    'name' => $appointment->barber->name,
                ],
                'user_id' => $appointment->user_id,
                'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                'start_time' => substr($appointment->start_time, 0, 5), // Remove seconds
            ])
            ->all();

        // Fetch admin/barber users (not barbers table)
        $barbers = \App\Models\User::role('admin')->orderBy('name')->get(['id', 'name'])->toArray();
        $barberIds = collect($barbers)->pluck('id');
        $barberDayOffDates = BarberDayOff::query()
            ->whereIn('barber_id', $barberIds)
            ->whereBetween('day_off_date', [$tomorrow->toDateString(), $endOfWeek->toDateString()])
            ->get()
            ->groupBy('barber_id')
            ->map(fn ($dayOffs) => $dayOffs
                ->map(fn (BarberDayOff $dayOff) => $dayOff->day_off_date->format('Y-m-d'))
                ->values()
                ->all()
            )
            ->toArray();

        return Inertia::render('Scheduling', [
            'barbers' => $barbers,
            'days' => $days,
            'appointments' => $appointments,
            'barberDayOffDates' => $barberDayOffDates,
            'isAdminOrBarber' => $isAdminOrBarber,
        ]);
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $appointmentDate = Carbon::createFromFormat('Y-m-d', $validated['appointment_date']);

        if (!Appointment::isWithinCurrentWeek($appointmentDate)) {
            return back()->withErrors([
                'appointment_date' => 'Appointments must be booked for a future day in the current week.',
            ]);
        }

        if ($appointmentDate->isTuesday()) {
            return back()->withErrors([
                'appointment_date' => 'Appointments are not available on Tuesdays.',
            ]);
        }

        $isBarberDayOff = BarberDayOff::where('barber_id', $validated['barber_id'])
            ->whereDate('day_off_date', $validated['appointment_date'])
            ->exists();

        if ($isBarberDayOff) {
            return back()->withErrors([
                'appointment_date' => 'This barber is unavailable on the selected date.',
            ]);
        }

        $exists = Appointment::where('barber_id', $validated['barber_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('start_time', $validated['start_time'])
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'start_time' => 'This time slot has already been booked for the selected barber.',
            ]);
        }

        Appointment::create([
            'user_id' => $request->user()->id,
            'barber_id' => $validated['barber_id'],
            'appointment_date' => $validated['appointment_date'],
            'start_time' => $validated['start_time'],
            'status' => Appointment::STATUS_BOOKED,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Your appointment has been scheduled.',
        ]);

        return to_route('appointments');
    }

    public function destroy(Request $request, Appointment $appointment): RedirectResponse
    {
        if ($request->user()->id !== $appointment->user_id) {
            abort(403);
        }

        $appointment->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Your appointment has been cancelled.',
        ]);

        return back();
    }
}
