<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Add doctor</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-2xl sm:px-6 lg:px-8">
            {{-- enctype is required for file uploads --}}
            <form method="POST" action="{{ route('doctors.store') }}" enctype="multipart/form-data"
                  class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @include('doctors._form')

                <div class="flex items-center gap-4">
                    <x-primary-button>Save doctor</x-primary-button>
                    <a href="{{ route('doctors.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
