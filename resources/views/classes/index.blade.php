@extends('layouts.app')
@section('title', __('Tunnid'))
@section('description', __('Zen Co. tundide kataloog: filtreeri taseme, juhendaja ja hinna järgi.'))

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <h1 class="text-4xl font-bold">{{ __('Tunnid') }}</h1>

    <form method="GET" action="{{ route('classes.index') }}" class="mt-6 grid gap-3 md:grid-cols-5">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Otsing') }}" aria-label="{{ __('Otsing') }}" class="input w-full md:col-span-2">

        <select name="level" aria-label="{{ __('Tase') }}" class="select w-full">
            <option value="">{{ __('Iga tase') }}</option>
            @foreach (\App\Models\YogaClass::LEVEL_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(request('level') === $value)>{{ __($label) }}</option>
            @endforeach
        </select>

        <select name="instructor" aria-label="{{ __('Juhendaja') }}" class="select w-full">
            <option value="">{{ __('Kõik juhendajad') }}</option>
            @foreach ($instructors as $instructor)
                <option value="{{ $instructor->id }}" @selected((string) request('instructor') === (string) $instructor->id)>{{ $instructor->name }}</option>
            @endforeach
        </select>

        <select name="sort" aria-label="{{ __('Sorteerimine') }}" class="select w-full">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>{{ __('Uuemad enne') }}</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('Hind ↑') }}</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('Hind ↓') }}</option>
            <option value="duration" @selected(request('sort') === 'duration')>{{ __('Kestuse järgi') }}</option>
        </select>

        <div class="flex gap-2 md:col-span-5">
            <button class="btn btn-primary">{{ __('Rakenda') }}</button>
            <a href="{{ route('classes.index') }}" class="btn btn-ghost">{{ __('Lähtesta') }}</a>
        </div>
    </form>

    @if ($classes->isEmpty())
        <p class="mt-10 text-center">{{ __('Midagi ei leitud. Proovi filtreid muuta.') }}</p>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($classes as $class)
                <a href="{{ route('classes.show', $class) }}" class="card bg-base-200 shadow transition hover:shadow-lg">
                    <figure class="aspect-[4/3] bg-base-300">
                        @if ($class->imageUrl())
                            <img src="{{ $class->imageUrl() }}" alt="{{ $class->title }}" loading="lazy" class="h-full w-full object-cover">
                        @else
                            <span class="text-5xl" aria-hidden="true">🧘</span>
                        @endif
                    </figure>
                    <div class="card-body">
                        <h2 class="card-title">{{ $class->title }}</h2>
                        <p class="text-sm opacity-80">{{ $class->instructor->name }}</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="badge badge-secondary">{{ $class->levelLabel() }}</span>
                            <span class="badge badge-outline">{{ __(':minutes min', ['minutes' => $class->duration]) }}</span>
                        </div>
                        <p class="font-semibold text-primary">{{ number_format($class->price, 2) }} €</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">{{ $classes->links() }}</div>
    @endif
</div>
@endsection