<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'barber_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'appointment_date' => [
                'required',
                'date_format:Y-m-d',
                function ($attribute, $value, $fail) {
                    try {
                        $date = Carbon::createFromFormat('Y-m-d', $value);
                    } catch (\Exception $exception) {
                        $fail('The appointment date must be a valid date.');

                        return;
                    }

                    if (!Appointment::isWithinCurrentWeek($date)) {
                        $fail('Appointments must be booked for a future day in the current week.');
                    }
                },
            ],
            'start_time' => ['required', 'date_format:H:i', Rule::in(Appointment::availableStartTimes())],
        ];
    }
}
