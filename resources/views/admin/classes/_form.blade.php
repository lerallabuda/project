<x-input name="title" label="Название" :value="$yogaClass->title" required />

<div class="fieldset">
    <label for="description" class="label">Описание</label>
    <textarea id="description" name="description" rows="5" required
        class="textarea w-full @error('description') textarea-error @enderror">{{ old('description', $yogaClass->description) }}</textarea>
    @error('description') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
</div>

<div class="fieldset">
    <label for="instructor_id" class="label">Инструктор</label>
    <select id="instructor_id" name="instructor_id" class="select w-full" required>
        @foreach ($instructors as $instructor)
            <option value="{{ $instructor->id }}" @selected((int) old('instructor_id', $yogaClass->instructor_id) === $instructor->id)>
                {{ $instructor->name }}
            </option>
        @endforeach
    </select>
    @error('instructor_id') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
</div>

<div class="fieldset">
    <label for="level" class="label">Уровень</label>
    <select id="level" name="level" class="select w-full" required>
        @foreach (\App\Models\YogaClass::LEVEL_LABELS as $value => $label)
            <option value="{{ $value }}" @selected(old('level', $yogaClass->level) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('level') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <x-input name="duration" label="Длительность, мин" type="number" :value="$yogaClass->duration" required />
    <x-input name="price" label="Цена, €" type="number" step="0.01" :value="$yogaClass->price" required />
</div>

<div class="fieldset">
    <label for="image" class="label">Фото (JPG, PNG, WebP, до 2 МБ)</label>
    @if ($yogaClass->imageUrl())
        <img src="{{ $yogaClass->imageUrl() }}" alt="Текущее фото" class="mb-2 h-32 rounded-box object-cover">
    @endif
    <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"
        class="file-input w-full @error('image') file-input-error @enderror">
    @error('image') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
</div>