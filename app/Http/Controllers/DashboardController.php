<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        if ($user->hasRole('superadmin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('admin')) {
            return $this->barberDashboard($user);
        }

        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();

        $appointments = $user->appointments()
            ->whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])
            ->with('barber')
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get()
            ->map(fn (Appointment $appointment) => [
                'id' => $appointment->id,
                'barber' => [
                    'id' => $appointment->barber->id,
                    'name' => $appointment->barber->name,
                ],
                'appointment_date' => $appointment->appointment_date->format('Y-m-d'),
                'start_time' => $appointment->start_time,
                'status' => $appointment->status,
            ])
            ->all();

        return Inertia::render('Dashboard', [
            'upcomingAppointments' => $appointments,
        ]);
    }

    private function adminDashboard(): Response
    {
        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();

        // Calculate statistics
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $weeklyAppointments = Appointment::whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])->count();
        $weeklyUniqueCustomers = Appointment::whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])
            ->distinct('user_id')
            ->count('user_id');

        $monthlyAppointments = Appointment::whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->count();
        $monthlyUniqueCustomers = Appointment::whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->distinct('user_id')
            ->count('user_id');

        return Inertia::render('AdminDashboard', [
            'weeklyStats' => [
                'total' => $weeklyAppointments,
                'unique_customers' => $weeklyUniqueCustomers,
            ],
            'monthlyStats' => [
                'total' => $monthlyAppointments,
                'unique_customers' => $monthlyUniqueCustomers,
            ],
            'appointmentTrend' => $this->getAppointmentTrend(),
            'statusBreakdown' => $this->getStatusBreakdown(),
            'topBarbers' => $this->getTopBarbers(),
            'revenueTrend' => $this->getRevenueTrend(),
        ]);
    }

    private function barberDashboard($user): Response
    {
        $today = Carbon::today();
        $endOfWeek = $today->copy()->endOfWeek();

        // Monthly statistics
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        $weeklyTotal = $user->barberAppointments()
            ->whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])
            ->count();

        $uniqueCustomersThisWeek = $user->barberAppointments()
            ->whereBetween('appointment_date', [$today->toDateString(), $endOfWeek->toDateString()])
            ->distinct('user_id')
            ->count('user_id');

        $monthlyTotal = $user->barberAppointments()
            ->whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->count();

        $uniqueCustomersThisMonth = $user->barberAppointments()
            ->whereBetween('appointment_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->distinct('user_id')
            ->count('user_id');

        return Inertia::render('BarberDashboard', [
            'weeklyStats' => [
                'total' => $weeklyTotal,
                'unique_customers' => $uniqueCustomersThisWeek,
            ],
            'monthlyStats' => [
                'total' => $monthlyTotal,
                'unique_customers' => $uniqueCustomersThisMonth,
            ],
            'appointmentTrend' => $this->getBarberAppointmentTrend($user->id),
            'statusBreakdown' => $this->getBarberStatusBreakdown($user->id),
            'satisfaction' => $this->getBarberSatisfaction($user->id),
            'peakHours' => $this->getBarberPeakHours($user->id),
            'revenueTrend' => $this->getBarberRevenueTrend($user->id),
        ]);
    }

    private function getAppointmentTrend(int $days = 30): array
    {
        $startDate = Carbon::today()->subDays($days);
        $endDate = Carbon::today();

        $trend = Appointment::selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn ($item) => [
                'date' => Carbon::parse($item->date)->format('M d'),
                'count' => $item->count,
            ])
            ->toArray();

        return $trend;
    }

    private function getStatusBreakdown(): array
    {
        $statuses = ['booked', 'completed', 'cancelled'];
        $total = Appointment::count();

        $breakdown = [];
        foreach ($statuses as $status) {
            $count = Appointment::where('status', $status)->count();
            $breakdown[] = [
                'status' => $status,
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0,
            ];
        }

        return $breakdown;
    }

    private function getTopBarbers(int $limit = 5): array
    {
        return Appointment::selectRaw('barber_id, COUNT(*) as appointment_count')
            ->with('barber')
            ->groupBy('barber_id')
            ->orderByRaw('COUNT(*) DESC')
            ->limit($limit)
            ->get()
            ->map(fn ($item) => [
                'id' => $item->barber_id,
                'name' => $item->barber->name,
                'appointmentCount' => $item->appointment_count,
            ])
            ->toArray();
    }

    private function getRevenueTrend(int $days = 30): array
    {
        $startDate = Carbon::today()->subDays($days);
        $endDate = Carbon::today();
        $baseRate = 50; // Base service rate, adjust as needed

        $trend = Appointment::selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn ($item) => [
                'date' => Carbon::parse($item->date)->format('M d'),
                'revenue' => $item->count * $baseRate,
            ])
            ->toArray();

        return $trend;
    }

    private function getBarberAppointmentTrend(int $barberId, int $days = 30): array
    {
        $startDate = Carbon::today()->subDays($days);
        $endDate = Carbon::today();

        $trend = Appointment::selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->where('barber_id', $barberId)
            ->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn ($item) => [
                'date' => Carbon::parse($item->date)->format('M d'),
                'count' => $item->count,
            ])
            ->toArray();

        return $trend;
    }

    private function getBarberStatusBreakdown(int $barberId): array
    {
        $statuses = ['booked', 'completed', 'cancelled'];
        $total = Appointment::where('barber_id', $barberId)->count();

        $breakdown = [];
        foreach ($statuses as $status) {
            $count = Appointment::where('barber_id', $barberId)->where('status', $status)->count();
            $breakdown[] = [
                'status' => $status,
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 1) : 0,
            ];
        }

        return $breakdown;
    }

    private function getBarberSatisfaction(int $barberId): array
    {
        // Placeholder satisfaction metric - can be updated when ratings system is added
        return [
            'rating' => 4.5,
            'totalReviews' => 24,
            'percentage' => 90,
        ];
    }

    private function getBarberPeakHours(int $barberId): array
    {
        $timeSlots = ['10:00', '10:40', '11:20', '12:00', '13:00', '13:40', '14:20', '15:00', '15:40', '16:20', '17:00'];

        $peakHours = [];
        foreach ($timeSlots as $time) {
            $count = Appointment::where('barber_id', $barberId)->where('start_time', $time)->count();
            if ($count > 0) {
                $peakHours[] = [
                    'hour' => Carbon::createFromFormat('H:i', $time)->format('h A'),
                    'count' => $count,
                ];
            }
        }

        return array_slice($peakHours, 0, 8);
    }

    private function getBarberRevenueTrend(int $barberId, int $days = 30): array
    {
        $startDate = Carbon::today()->subDays($days);
        $endDate = Carbon::today();
        $baseRate = 50; // Base service rate, adjust as needed

        $trend = Appointment::selectRaw('DATE(appointment_date) as date, COUNT(*) as count')
            ->where('barber_id', $barberId)
            ->whereBetween('appointment_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn ($item) => [
                'date' => Carbon::parse($item->date)->format('M d'),
                'revenue' => $item->count * $baseRate,
            ])
            ->toArray();

        return $trend;
    }
}
