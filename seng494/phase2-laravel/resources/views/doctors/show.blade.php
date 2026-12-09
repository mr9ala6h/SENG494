<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $doctor->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-6 sm:px-6 lg:px-8">
            <x-flash />

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <div class="flex gap-6">
                    @if ($doctor->photo_url)
                        <img src="{{ $doctor->photo_url }}" alt="Photo of {{ $doctor->name }}"
                             class="h-28 w-28 rounded-full object-cover">
                    @endif
                    <dl class="grid flex-1 grid-cols-3 gap-y-2 text-sm">
                        <dt class="text-gray-500">Specialty</dt><dd class="col-span-2">{{ $doctor->specialty }}</dd>
                        <dt class="text-gray-500">Email</dt><dd class="col-span-2">{{ $doctor->email }}</dd>
                        <dt class="text-gray-500">Phone</dt><dd class="col-span-2">{{ $doctor->phone ?? '—' }}</dd>
                        <dt class="text-gray-500">Appointments</dt><dd class="col-span-2">{{ $doctor->appointments_count }}</dd>
                    </dl>
                </div>

                @if ($doctor->bio)
                    <p class="mt-4 text-gray-700">{{ $doctor->bio }}</p>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('appointments.create', ['doctor_id' => $doctor->id]) }}" class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">Book with this doctor</a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('doctors.edit', $doctor) }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm hover:bg-gray-50">Edit</a>
                        <form method="POST" action="{{ route('doctors.destroy', $doctor) }}"
                              onsubmit="return confirm('Delete this doctor?');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Delete</x-danger-button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Patient details are only shown to admins. --}}
            @if (auth()->user()->isAdmin())
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-3 font-semibold text-gray-800">Next scheduled appointments</h3>
                    @forelse ($upcoming as $a)
                        <p class="text-sm text-gray-700">
                            {{ $a->appointment_date->format('D d M Y') }} at {{ $a->short_time }} — {{ $a->patient_name }}
                        </p>
                    @empty
                        <p class="text-sm text-gray-500">Nothing scheduled.</p>
                    @endforelse
                </div>
            @endif

            <a href="{{ route('doctors.index') }}" class="text-sm text-teal-700 hover:underline">← All doctors</a>
        </div>
    </div>
</x-app-layout>
