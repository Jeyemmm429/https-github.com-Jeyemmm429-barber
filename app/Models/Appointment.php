<?php

namespace App\Models;

use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['user_id', 'barber_id', 'appointment_date', 'start_time', 'status'])]
class Appointment extends Model
{
    use HasFactory;

    public const STATUS_BOOKED = 'booked';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELED = 'canceled';

    /**
     * Get the model's attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function barber(): BelongsTo
    {
        return $this->belongsTo(User::class, 'barber_id');
    }

    public static function availableStartTimes(): array
    {
        return [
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
    }

    public static function isWithinCurrentWeek(Carbon $date): bool
    {
        $today = Carbon::today();

        return $date->gt($today)
            && $date->lte($today->copy()->endOfWeek());
    }
}
