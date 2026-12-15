@extends('layouts.app')
@section('title', __('Kontakt'))
@section('description', __('Võta ühendust Zen Co. joogastuudioga: küsimused, ettepanekud ja koostöö.'))

@section('content')
<div class="mx-auto grid max-w-5xl gap-8 p-6 md:grid-cols-3">
    <div class="md:col-span-2">
        <h1 class="text-4xl font-bold">{{ __('Kontakt') }}</h1>
        <p class="mt-2">{{ __('Küsimus või ettepanek? Kirjuta meile, vastame esimesel võimalusel.') }}</p>

        <form method="POST" action="{{ route('contact.store') }}" data-validate class="mt-6 space-y-2">
            @csrf

            <div class="hidden" aria-hidden="true">
                <input type="text" name="website" tabindex="-1" autocomplete="off">
            </div>

            <x-input name="name" :label="__('Nimi')" autocomplete="name" required />
            <x-input name="email" :label="__('E-post')" type="email" autocomplete="email" required />
            <x-input name="subject" :label="__('Teema')" required />

            <div class="fieldset">
                <label for="message" class="label">{{ __('Sõnum') }}</label>
                <textarea id="message" name="message" rows="6" required minlength="10"
                    class="textarea w-full @error('message') textarea-error @enderror">{{ old('message') }}</textarea>
                @error('message') <p class="text-error text-sm" role="alert">{{ $message }}</p> @enderror
            </div>

            <button class="btn btn-primary">{{ __('Saada sõnum') }}</button>
        </form>
    </div>

    <aside class="rounded-box bg-base-200 p-6">
        <x-picture name="studio" :alt="__('Stuudio sisevaade')" sizes="(min-width: 768px) 33vw, 100vw"
           width="1536" height="1024" class="mb-4 aspect-[3/2] w-full rounded-box object-cover" />
        <h2 class="text-xl font-semibold">{{ __('Stuudio') }}</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div><dt class="font-semibold">{{ __('Aadress') }}</dt><dd>Tallinn, Eesti</dd></div>
            <div><dt class="font-semibold">{{ __('E-post') }}</dt><dd>info@zenco.test</dd></div>
            <div><dt class="font-semibold">{{ __('Telefon') }}</dt><dd>+372 5555 5555</dd></div>
        </dl>
    </aside>
</div>
@endsection