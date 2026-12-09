<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Used by DoctorController@store and @update. */
class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        // The 'admin' middleware already checks this; this is a second guard.
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $doctor = $this->route('doctor'); // null on create

        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'specialty' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('doctors', 'email')->ignore($doctor)],
            'phone' => ['nullable', 'regex:/^\+?[0-9]{9,15}$/'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // 2 MB
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'The phone must be 9–15 digits.',
            'photo.max' => 'The photo must be 2 MB or smaller.',
        ];
    }
}
