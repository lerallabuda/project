
<x-input
    name="name"
    :label="__('Nimi')"
    :value="$instructor->name"
    required
/>

<x-input
    name="specialization"
    :label="__('Eriala')"
    :value="$instructor->specialization"
    required
/>

<div class="fieldset">
    <label for="bio" class="label">
        {{ __('Elulugu') }}
    </label>

    <textarea
        id="bio"
        name="bio"
        rows="5"
        required
        class="textarea w-full @error('bio') textarea-error @enderror"
    >{{ old('bio', $instructor->bio) }}</textarea>

    @error('bio')
        <p class="text-error text-sm" role="alert">
            {{ $message }}
        </p>
    @enderror
</div>

<div class="fieldset">
    <label class="label">
        {{ __('Foto') }}
    </label>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        @foreach ($photos as $photo)
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="photo"
                    value="{{ $photo }}"
                    class="peer sr-only"
                    @checked(old('photo', $instructor->photo) === $photo)
                    required
                >

                <div class="overflow-hidden rounded-xl border-2
                    border-transparent peer-checked:border-primary
                    peer-checked:ring-2 peer-checked:ring-primary
                    transition">

                    <img
                        src="{{ asset($photo) }}"
                        alt="{{ basename($photo) }}"
                        class="w-full h-36 object-cover"
                    >

                    <p class="p-2 text-xs text-center truncate">
                        {{ basename($photo) }}
                    </p>
                </div>
            </label>
        @endforeach
    </div>

    @error('photo')
        <p class="text-error text-sm" role="alert">
            {{ $message }}
        </p>
    @enderror
</div>
