{{-- Doctor grid + pagination. Used by index and by the AJAX search response. --}}
@if ($doctors->isEmpty())
    <p class="text-gray-500">No doctors found.</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($doctors as $doctor)
            <x-doctor-card :doctor="$doctor" />
        @endforeach
    </div>

    <div class="mt-6">
        {{ $doctors->links() }}
    </div>
@endif
