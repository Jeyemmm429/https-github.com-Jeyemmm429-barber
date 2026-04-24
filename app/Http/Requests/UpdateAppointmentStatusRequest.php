<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appointment = Appointment::find($this->route('appointment'));
        $user = $this->user();

        if (!$appointment) {
            return false;
        }

        // Superadmin can update any appointment
        if ($user->isSuperadmin()) {
            return true;
        }

        // Admin (barber) can only update their own appointments
        if ($user->isAdmin() && $appointment->barber_id === $user->id) {
            return true;
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([Appointment::STATUS_COMPLETED, Appointment::STATUS_CANCELED]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'The status must be either completed or canceled.',
        ];
    }
}
