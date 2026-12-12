<x-input name="name" :label="__('Nimi')" :value="$instructor->name" required />
<x-input name="specialization" :label="__('Eriala')" :value="$instructor->specialization" required />

<div class="fieldset">
    <label for="bio" class="label">{{ __('Elulugu') }}</label>
    <textarea id="bio" name="bio" rows="5" required
        class="textarea w-full @error('bio') textarea-error @enderror">{{ old('bio', $instructor->bio) }}</textarea>
    @error('bio') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
</div>

<div class="fieldset">
    <label for="photo" class="label">{{ __('Foto (JPG, PNG, WebP, kuni 2 MB)') }}</label>
    @if ($instructor->photoUrl())
        <img src="{{ $instructor->photoUrl() }}" alt="{{ __('Praegune foto') }}" class="mb-2 h-32 rounded-box object-cover">
    @endif
    <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp"
        class="file-input w-full @error('photo') file-input-error @enderror">
    @error('photo') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
</div>