
<x-input name="title" :label="__('Pealkiri')" :value="old('title', $yogaClass->title)" required />

<div class="fieldset">
    <label for="description" class="label">
        {{ __('Kirjeldus') }}
    </label>

    <textarea
        id="description"
        name="description"
        rows="5"
        required
        class="textarea w-full @error('description') textarea-error @enderror"
    >{{ old('description', $yogaClass->description) }}</textarea>

    @error('description')
        <p class="text-error text-sm" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="fieldset">
    <label for="instructor_id" class="label">
        {{ __('Juhendaja') }}
    </label>

    <select id="instructor_id" name="instructor_id" class="select w-full" required>
        @foreach ($instructors as $instructor)
            <option
                value="{{ $instructor->id }}"
                @selected((int) old('instructor_id', $yogaClass->instructor_id) === $instructor->id)
            >
                {{ $instructor->name }}
            </option>
        @endforeach
    </select>

    @error('instructor_id')
        <p class="text-error text-sm" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="fieldset">
    <label for="level" class="label">
        {{ __('Tase') }}
    </label>

    <select id="level" name="level" class="select w-full" required>
        @foreach (\App\Models\YogaClass::LEVEL_LABELS as $value => $label)
            <option
                value="{{ $value }}"
                @selected(old('level', $yogaClass->level) === $value)
            >
                {{ __($label) }}
            </option>
        @endforeach
    </select>

    @error('level')
        <p class="text-error text-sm" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <x-input
        name="duration"
        :label="__('Kestus, min')"
        type="number"
        :value="old('duration', $yogaClass->duration)"
        required
    />

    <x-input
        name="price"
        :label="__('Hind, €')"
        type="number"
        step="0.01"
        :value="old('price', $yogaClass->price)"
        required
    />
</div>

<div class="fieldset">
    <label class="label">{{ __('Foto') }}</label>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        @foreach ($images as $image)
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="image"
                    value="{{ $image }}"
                    class="peer sr-only"
                    @checked(old('image', $yogaClass->image) === $image)
                    required
                >

                <div class="overflow-hidden rounded-xl border-2 border-transparent
                    peer-checked:border-primary peer-checked:ring-2
                    peer-checked:ring-primary transition">

                    <img
                        src="{{ asset($image) }}"
                        alt="{{ basename($image) }}"
                        class="w-full h-28 object-cover"
                    >

                    <p class="p-2 text-xs text-center truncate">
                        {{ basename($image) }}
                    </p>
                </div>
            </label>
        @endforeach
    </div>

    @error('image')
        <p class="text-error text-sm" role="alert">{{ $message }}</p>
    @enderror
</div>
