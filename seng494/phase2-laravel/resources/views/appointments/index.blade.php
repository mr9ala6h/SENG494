<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ auth()->user()->isAdmin() ? 'All appointments' : 'My appointments' }}
            </h2>
            <a href="{{ route('appointments.create') }}" class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">+ Book appointment</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            {{-- Status filter --}}
            <div class="mb-4 flex gap-2 text-sm">
                <a href="{{ route('appointments.index') }}"
                   class="rounded px-3 py-1 {{ $status ? 'bg-white text-gray-700' : 'bg-gray-800 text-white' }}">All</a>
                @foreach (\App\Models\Appointment::STATUSES as $s)
                    <a href="{{ route('appointments.index', ['status' => $s]) }}"
                       class="rounded px-3 py-1 {{ $status === $s ? 'bg-gray-800 text-white' : 'bg-white text-gray-700' }}">{{ ucfirst($s) }}</a>
                @endforeach
            </div>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Time</th>
                            <th class="px-4 py-3">Patient</th>
                            <th class="px-4 py-3">Doctor</th>
                            <th class="px-4 py-3">Reason</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($appointments as $a)
                            <tr>
                                <td class="px-4 py-3">{{ $a->appointment_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $a->short_time }}</td>
                                <td class="px-4 py-3">
                                    {{ $a->patient_name }}<br>
                                    <span class="text-xs text-gray-500">{{ $a->patient_phone }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('doctors.show', $a->doctor) }}" class="hover:underline">{{ $a->doctor->name }}</a><br>
                                    <span class="text-xs text-gray-500">{{ $a->doctor->specialty }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $a->reason }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$a->status" /></td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <a href="{{ route('appointments.edit', $a) }}" class="text-teal-700 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('appointments.destroy', $a) }}" class="inline"
                                          onsubmit="return confirm('Delete this appointment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No appointments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">{{ $appointments->links() }}</div>
        </div>
    </div>
</x-app-layout>
