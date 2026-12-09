{{-- Usage: <x-flash /> — shows session('success') / session('error') once. --}}
@if (session('success'))
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-md bg-green-50 px-4 py-3 text-sm text-green-800 border border-green-200']) }}>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-800 border border-red-200']) }}>
        {{ session('error') }}
    </div>
@endif
