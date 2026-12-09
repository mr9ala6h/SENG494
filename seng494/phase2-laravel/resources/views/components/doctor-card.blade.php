{{-- Usage: <x-doctor-card :doctor="$doctor" /> --}}
@props(['doctor'])

<div {{ $attributes->merge(['class' => 'flex gap-4 rounded-lg bg-white p-4 shadow-sm border border-gray-100']) }}>
    @if ($doctor->photo_url)
        <img src="{{ $doctor->photo_url }}" alt="Photo of {{ $doctor->name }}"
             class="h-16 w-16 flex-none rounded-full object-cover">
    @else
        <div class="flex h-16 w-16 flex-none items-center justify-center rounded-full bg-teal-100 text-xl font-semibold text-teal-700">
            {{ mb_substr(str_replace('Dr. ', '', $doctor->name), 0, 1) }}
        </div>
    @endif

    <div class="min-w-0 flex-1">
        <a href="{{ route('doctors.show', $doctor) }}" class="font-semibold text-gray-900 hover:underline">
            {{ $doctor->name }}
        </a>
        <p class="text-sm text-gray-600">{{ $doctor->specialty }}</p>
        @isset($doctor->appointments_count)
            <p class="mt-1 text-xs text-gray-500">{{ $doctor->appointments_count }} appointment(s)</p>
        @endisset
        <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id]) }}"
           class="mt-2 inline-block text-sm font-medium text-teal-700 hover:underline">Book →</a>
    </div>
</div>
