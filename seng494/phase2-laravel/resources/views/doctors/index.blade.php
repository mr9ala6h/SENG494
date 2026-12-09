<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Doctors</h2>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('doctors.create') }}" class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">+ Add doctor</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <x-flash />

            {{-- Works without JavaScript (GET form); with JavaScript it updates live. --}}
            <form method="GET" action="{{ route('doctors.index') }}" class="mb-6" role="search">
                <x-input-label for="q" value="Search by name or specialty" />
                <div class="mt-1 flex gap-2">
                    <x-text-input id="q" name="q" type="search" class="block w-full"
                                  :value="$q" autocomplete="off" placeholder="e.g. Pediatrics" />
                    <x-secondary-button type="submit">Search</x-secondary-button>
                </div>
                <p id="search-status" class="mt-1 text-xs text-gray-500" aria-live="polite"></p>
            </form>

            <div id="doctor-grid">
                @include('doctors._grid')
            </div>
        </div>
    </div>

    {{-- Bonus: AJAX live search (no page reload). --}}
    <script>
        (() => {
            const input = document.getElementById('q');
            const grid = document.getElementById('doctor-grid');
            const status = document.getElementById('search-status');
            let timer, controller;

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(async () => {
                    controller?.abort();
                    controller = new AbortController();
                    const url = new URL(@json(route('doctors.search')));
                    url.searchParams.set('q', input.value);

                    try {
                        const res = await fetch(url, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            signal: controller.signal,
                        });
                        if (!res.ok) throw new Error(res.status);
                        const data = await res.json();
                        grid.innerHTML = data.html; // HTML is escaped server-side by Blade
                        status.textContent = `${data.total} doctor(s) found`;
                        history.replaceState(null, '', input.value ? `?q=${encodeURIComponent(input.value)}` : location.pathname);
                    } catch (e) {
                        if (e.name !== 'AbortError') status.textContent = 'Search failed. Press Search to try again.';
                    }
                }, 300);
            });
        })();
    </script>
</x-app-layout>
