<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Support\Carbon;
use Inertia\Inertia;

class AdminRecordController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();

        // Weekly appointments
        $weeklyAppointments = Appointment::with(['user', 'barber'])
            ->whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get()
            ->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'user_name' => $appointment->user->name,
                    'user_email' => $appointment->user->email,
                    'barber_name' => $appointment->barber->name,
                    'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                    'start_time' => $appointment->start_time,
                    'status' => $appointment->status,
                ];
            });

        // Monthly statistics
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $monthlyTotal = Appointment::whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->count();

        $weeklyTotal = $weeklyAppointments->count();
        $uniqueCustomersThisWeek = $weeklyAppointments->pluck('user_name')->unique()->count();
        $uniqueCustomersThisMonth = Appointment::whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->distinct('user_id')
            ->count('user_id');

        return Inertia::render('AdminRecords', [
            'appointments' => $weeklyAppointments,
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
}
