{{-- Shared by create and edit. old() refills fields after a validation error. --}}
@csrf

<div>
    <x-input-label for="name" value="Name" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                  :value="old('name', $doctor->name)" required maxlength="100" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div>
    <x-input-label for="specialty" value="Specialty" />
    <x-text-input id="specialty" name="specialty" type="text" class="mt-1 block w-full"
                  :value="old('specialty', $doctor->specialty)" required maxlength="100" />
    <x-input-error :messages="$errors->get('specialty')" class="mt-2" />
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                      :value="old('email', $doctor->email)" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="phone" value="Phone (optional)" />
        <x-text-input id="phone" name="phone" type="tel" class="mt-1 block w-full"
                      :value="old('phone', $doctor->phone)" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="bio" value="Bio (optional)" />
    <textarea id="bio" name="bio" rows="3" maxlength="1000"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('bio', $doctor->bio) }}</textarea>
    <x-input-error :messages="$errors->get('bio')" class="mt-2" />
</div>

<div>
    <x-input-label for="photo" value="Photo (JPG, PNG or WebP, max 2 MB)" />
    @if ($doctor->photo_url)
        <img src="{{ $doctor->photo_url }}" alt="Current photo" class="my-2 h-16 w-16 rounded-full object-cover">
    @endif
    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp"
           class="mt-1 block w-full text-sm text-gray-700">
    <x-input-error :messages="$errors->get('photo')" class="mt-2" />
</div>
