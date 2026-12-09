{{-- Shared by create and edit. old() refills fields after a validation error. --}}
@csrf

@php
    $statuses = auth()->user()->isAdmin()
        ? \App\Models\Appointment::STATUSES
        : ['scheduled', 'cancelled'];
@endphp

<div>
    <x-input-label for="doctor_id" value="Doctor" />
    <select id="doctor_id" name="doctor_id" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <option value="">— choose a doctor —</option>
        @foreach ($doctors as $d)
            <option value="{{ $d->id }}" @selected((string) old('doctor_id', $appointment->doctor_id) === (string) $d->id)>
                {{ $d->name }} ({{ $d->specialty }})
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="patient_name" value="Patient name" />
        <x-text-input id="patient_name" name="patient_name" type="text" class="mt-1 block w-full"
                      :value="old('patient_name', $appointment->patient_name ?? auth()->user()->name)" required maxlength="100" />
        <x-input-error :messages="$errors->get('patient_name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="patient_phone" value="Patient phone" />
        <x-text-input id="patient_phone" name="patient_phone" type="tel" class="mt-1 block w-full"
                      :value="old('patient_phone', $appointment->patient_phone)" required />
        <x-input-error :messages="$errors->get('patient_phone')" class="mt-2" />
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="appointment_date" value="Date" />
        <x-text-input id="appointment_date" name="appointment_date" type="date" class="mt-1 block w-full"
                      :value="old('appointment_date', $appointment->appointment_date?->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('appointment_date')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="appointment_time" value="Time (08:00 – 16:30)" />
        <x-text-input id="appointment_time" name="appointment_time" type="time" min="08:00" max="16:30" step="1800"
                      class="mt-1 block w-full"
                      :value="old('appointment_time', $appointment->appointment_time ? $appointment->short_time : '')" required />
        <x-input-error :messages="$errors->get('appointment_time')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="reason" value="Reason (optional)" />
    <x-text-input id="reason" name="reason" type="text" class="mt-1 block w-full"
                  :value="old('reason', $appointment->reason)" maxlength="255" />
    <x-input-error :messages="$errors->get('reason')" class="mt-2" />
</div>

<div>
    <x-input-label for="status" value="Status" />
    <select id="status" name="status"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @foreach ($statuses as $s)
            <option value="{{ $s }}" @selected(old('status', $appointment->status ?? 'scheduled') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>
