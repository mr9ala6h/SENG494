<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Used by AppointmentController@store and @update. */
class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appointment = $this->route('appointment'); // null on create
        $user = $this->user();

        // On update, only the owner or an admin may change the booking.
        return $appointment === null
            || $user->isAdmin()
            || (int) $appointment->user_id === (int) $user->id;
    }

    public function rules(): array
    {
        $appointment = $this->route('appointment');
        $isNew = $appointment === null;

        // Users may only keep or cancel a booking; admins can also mark it completed.
        $allowedStatuses = $this->user()->isAdmin()
            ? Appointment::STATUSES
            : ['scheduled', 'cancelled'];

        return [
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'patient_name' => ['required', 'string', 'min:3', 'max:100'],
            'patient_phone' => ['required', 'regex:/^\+?[0-9]{9,15}$/'],
            'appointment_date' => array_filter([
                'required',
                'date_format:Y-m-d',
                $isNew ? 'after_or_equal:today' : null, // old bookings can still be edited
            ]),
            'appointment_time' => [
                'required',
                'date_format:H:i',
                'after_or_equal:08:00',
                'before_or_equal:16:30',
                // Same doctor, same date, same time = taken.
                Rule::unique('appointments', 'appointment_time')
                    ->where('doctor_id', $this->input('doctor_id'))
                    ->where('appointment_date', $this->input('appointment_date'))
                    ->ignore($appointment),
            ],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in($allowedStatuses)],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_phone.regex' => 'The phone must be 9–15 digits.',
            'appointment_date.after_or_equal' => 'The date cannot be in the past.',
            'appointment_time.after_or_equal' => 'Clinic hours are 08:00 to 16:30.',
            'appointment_time.before_or_equal' => 'Clinic hours are 08:00 to 16:30.',
            'appointment_time.unique' => 'This doctor is already booked at that time.',
        ];
    }

    public function attributes(): array
    {
        return ['doctor_id' => 'doctor'];
    }
}
