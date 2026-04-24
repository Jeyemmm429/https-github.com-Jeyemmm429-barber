<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAppointmentStatusRequest;
use App\Models\Appointment;
use App\Models\BarberDayOff;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class BarberRecordController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();
        $tomorrow = $today->copy()->addDay();

        // Get appointments where this admin user is the barber
        $weeklyAppointments = Appointment::where('barber_id', $user->id)
            ->whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])
            ->with('user')
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get()
            ->map(fn($apt) => [
                'id' => $apt->id,
                'customer_name' => $apt->user->name,
                'customer_email' => $apt->user->email,
                'appointment_date' => $apt->appointment_date->format('Y-m-d'),
                'start_time' => $apt->start_time,
                'status' => $apt->status,
            ]);

        $appointmentDates = $weeklyAppointments
            ->pluck('appointment_date')
            ->unique()
            ->values();

        $dayOffCandidates = [];
        for ($date = $tomorrow; $date->lte($endOfWeek); $date->addDay()) {
            if ($date->isTuesday()) {
                continue;
            }

            $dateString = $date->format('Y-m-d');

            $dayOffCandidates[] = [
                'value' => $dateString,
                'label' => $date->format('l, M j'),
                'hasAppointments' => $appointmentDates->contains($dateString),
            ];
        }

        $dayOffs = BarberDayOff::where('barber_id', $user->id)
            ->whereBetween('day_off_date', [$tomorrow->toDateString(), $endOfWeek->toDateString()])
            ->orderBy('day_off_date')
            ->get()
            ->map(fn (BarberDayOff $dayOff) => [
                'id' => $dayOff->id,
                'day_off_date' => $dayOff->day_off_date->format('Y-m-d'),
            ]);

        // Monthly statistics for this barber
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $monthlyTotal = Appointment::where('barber_id', $user->id)
            ->whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->count();

        $weeklyTotal = $weeklyAppointments->count();
        $uniqueCustomersThisWeek = $weeklyAppointments->pluck('customer_name')->unique()->count();
        $uniqueCustomersThisMonth = Appointment::where('barber_id', $user->id)
            ->whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->distinct('user_id')
            ->count('user_id');

        return Inertia::render('BarberRecords', [
            'appointments' => $weeklyAppointments,
            'dayOffCandidates' => $dayOffCandidates,
            'dayOffs' => $dayOffs,
            'fixedDayOffLabel' => 'Every Tuesday is a fixed day off.',
            'weeklyStats' => [
                'total' => $weeklyTotal,
                'unique_customers' => $uniqueCustomersThisWeek,
            ],
            'monthlyStats' => [
                'total' => $monthlyTotal,
                'unique_customers' => $uniqueCustomersThisMonth,
            ],
        ]);
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, Appointment $appointment)
    {
        $appointment->update([
            'status' => $request->validated()['status'],
        ]);

        return response()->json([
            'appointment' => [
                'id' => $appointment->id,
                'status' => $appointment->status,
            ],
        ]);
    }
}
