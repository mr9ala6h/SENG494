<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    public const STATUSES = ['scheduled', 'completed', 'cancelled'];

    /** user_id is set through $user->appointments()->create(), not mass assignment. */
    protected $fillable = [
        'doctor_id',
        'patient_name',
        'patient_phone',
        'appointment_date',
        'appointment_time',
        'reason',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
        ];
    }

    /** An appointment belongs to one doctor. */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /** The account that made the booking. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** "09:00:00" -> "09:00" for forms and tables. */
    public function getShortTimeAttribute(): string
    {
        return substr((string) $this->appointment_time, 0, 5);
    }
}
