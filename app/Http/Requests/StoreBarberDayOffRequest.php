<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class StoreBarberDayOffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'day_off_date' => [
                'required',
                'date_format:Y-m-d',
                function ($attribute, $value, $fail) {
                    try {
                        $date = Carbon::createFromFormat('Y-m-d', $value);
                    } catch (\Exception $exception) {
                        $fail('The day off date must be a valid date.');

                        return;
                    }

                    if (!Appointment::isWithinCurrentWeek($date)) {
                        $fail('Day off can only be set for a future day in the current week.');
                    }

                    if ($date->isTuesday()) {
                        $fail('Tuesday is already a fixed day off.');
                    }
                },
            ],
        ];
    }
}
