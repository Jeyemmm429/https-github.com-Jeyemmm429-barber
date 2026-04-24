<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarberDayOffRequest;
use App\Models\Appointment;
use App\Models\BarberDayOff;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BarberDayOffController extends Controller
{
    public function store(StoreBarberDayOffRequest $request): JsonResponse
    {
        $user = $request->user();
        $date = Carbon::createFromFormat('Y-m-d', $request->validated()['day_off_date']);
        $dateString = $date->toDateString();

        $hasAppointments = Appointment::where('barber_id', $user->id)
            ->whereDate('appointment_date', $dateString)
            ->exists();

        if ($hasAppointments) {
            return response()->json([
                'message' => 'You cannot mark a day off when appointments already exist for that date.',
            ], 422);
        }

        $exists = BarberDayOff::where('barber_id', $user->id)
            ->whereDate('day_off_date', $dateString)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'This date is already marked as day off.',
            ], 422);
        }

        $dayOff = BarberDayOff::create([
            'barber_id' => $user->id,
            'day_off_date' => $dateString,
        ]);

        return response()->json([
            'dayOff' => [
                'id' => $dayOff->id,
                'day_off_date' => $dayOff->day_off_date->format('Y-m-d'),
            ],
            'message' => 'Day off added successfully.',
        ]);
    }

    public function destroy(Request $request, BarberDayOff $dayOff): JsonResponse
    {
        if ($request->user()->id !== $dayOff->barber_id) {
            abort(403);
        }

        $dayOff->delete();

        return response()->json([
            'message' => 'Day off removed successfully.',
        ]);
    }
}
