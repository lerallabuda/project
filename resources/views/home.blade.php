@extends('layouts.app')

@push('head')
    <script type="application/ld+json">{!! json_encode($structured, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
@php
    $features = [
        ['icon' => '🌱', 'title' => __('Igale tasemele'), 'text' => __('Algajatest edasijõudnuteni: leiad tunni, mis sobib sinu tempoga.')],
        ['icon' => '🫶', 'title' => __('Väikesed rühmad'), 'text' => __('Kuni 12 osalejat tunnis, et juhendaja jõuaks igaühe juurde.')],
        ['icon' => '🧘', 'title' => __('Kogenud juhendajad'), 'text' => __('Sertifitseeritud õpetajad, kes hoolivad sinu turvalisusest ja progressist.')],
    ];
@endphp

{{-- Hero --}}
<section class="paper">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-6 py-12 lg:grid-cols-2 lg:py-20">
        <div>
            <h1 class="font-display text-5xl font-bold leading-tight text-primary lg:text-6xl">{{ __('Leia oma tasakaal') }}</h1>
            <p class="mt-6 max-w-prose text-lg">{{ __('Zen Co. joogastuudio. Tunnid igale tasemele.') }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">{{ __('Alusta harjutamist') }}</a>
                @else
                    <a href="{{ route('booking.create') }}" class="btn btn-primary btn-lg">{{ __('Broneeri tund') }}</a>
                @endguest
                <a href="{{ route('classes.index') }}" class="btn btn-ghost btn-lg">{{ __('Vaata tunde') }}</a>
            </div>
        </div>
        <div class="aspect-[3/2] overflow-hidden rounded-box bg-base-300 shadow-lg">
            <x-picture name="hero" :alt="__('Joogatund valgusküllases stuudios')"
                       sizes="(min-width: 1024px) 50vw, 100vw" :eager="true"
                       width="1536" height="1024" class="h-full w-full object-cover" />
        </div>
    </div>
</section>

{{-- Преимущества --}}
<section class="mx-auto max-w-6xl px-6 py-14">
    <div class="grid gap-6 md:grid-cols-3">
        @foreach ($features as $feature)
            <article class="reveal card bg-base-200 shadow-sm">
                <div class="card-body">
                    <div class="text-4xl" aria-hidden="true">{{ $feature['icon'] }}</div>
                    <h2 class="card-title font-display text-2xl">{{ $feature['title'] }}</h2>
                    <p>{{ $feature['text'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Карусель занятий --}}
@if ($classes->isNotEmpty())
    <section class="bg-base-200 py-14" aria-labelledby="classes-heading">
        <div class="mx-auto max-w-6xl px-6" data-carousel>
            <div class="flex items-end justify-between gap-4">
                <h2 id="classes-heading" class="font-display text-3xl font-bold">{{ __('Meie tunnid') }}</h2>
                <div class="flex gap-2">
                    <button type="button" class="btn btn-circle btn-outline" data-carousel-prev aria-label="{{ __('Eelmine') }}">‹</button>
                    <button type="button" class="btn btn-circle btn-outline" data-carousel-next aria-label="{{ __('Järgmine') }}">›</button>
                </div>
            </div>

            <div class="carousel carousel-center mt-6 w-full gap-4 rounded-box pb-2" data-carousel-track
                 tabindex="0" role="region" aria-label="{{ __('Tunnide loend') }}">
                @foreach ($classes as $class)
                    <div class="carousel-item w-72 sm:w-80">
                        <a href="{{ route('classes.show', $class) }}" class="card w-full bg-base-100 shadow transition hover:shadow-lg">
                            <figure class="aspect-[4/3] bg-base-300">
                                @if ($class->imageUrl())
                                    <img src="{{ $class->imageUrl() }}" alt="" width="640" height="480"
                                         loading="lazy" decoding="async" class="h-full w-full object-cover">
                                @else
                                    <span class="text-5xl" aria-hidden="true">🧘</span>
                                @endif
                            </figure>
                            <div class="card-body">
                                <h3 class="card-title">{{ $class->title }}</h3>
                                <p class="text-sm">{{ $class->instructor->name }}</p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="badge badge-secondary">{{ $class->levelLabel() }}</span>
                                    <span class="badge badge-outline">{{ __(':minutes min', ['minutes' => $class->duration]) }}</span>
                                </div>
                                <p class="font-semibold text-primary">{{ number_format($class->price, 2) }} €</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('classes.index') }}" class="btn btn-primary">{{ __('Vaata tunde') }}</a>
            </div>
        </div>
    </section>
@endif

{{-- Инструкторы --}}
@if ($instructors->isNotEmpty())
    <section class="mx-auto max-w-6xl px-6 py-14" aria-labelledby="team-heading">
        <h2 id="team-heading" class="font-display text-3xl font-bold">{{ __('Meie juhendajad') }}</h2>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($instructors as $instructor)
                <article class="reveal card bg-base-200 text-center shadow-sm">
                    <figure class="aspect-square w-full bg-base-300">
                        @if ($instructor->photoUrl())
                            <img src="{{ $instructor->photoUrl() }}" alt="{{ $instructor->name }}" width="480" height="480"
                                 loading="lazy" decoding="async" class="h-full w-full object-cover">
                        @else
                            <span class="text-6xl" aria-hidden="true">🧘</span>
                        @endif
                    </figure>
                    <div class="card-body items-center">
                        <h3 class="card-title">{{ $instructor->name }}</h3>
                        <p class="text-sm">{{ $instructor->specialization }}</p>
                        <button type="button" class="btn btn-outline btn-sm" data-modal-open="instructor-{{ $instructor->id }}">
                            {{ __('Loe lähemalt') }}
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        @foreach ($instructors as $instructor)
            <dialog id="instructor-{{ $instructor->id }}" class="modal" aria-labelledby="instructor-{{ $instructor->id }}-title">
                <div class="modal-box">
                    <h3 id="instructor-{{ $instructor->id }}-title" class="font-display text-2xl font-bold">{{ $instructor->name }}</h3>
                    <p class="text-sm">{{ $instructor->specialization }}</p>
                    <p class="mt-4 whitespace-pre-line">{{ $instructor->bio }}</p>
                    <div class="modal-action">
                        <form method="dialog"><button class="btn">{{ __('Sulge') }}</button></form>
                    </div>
                </div>
                <form method="dialog" class="modal-backdrop"><button aria-label="{{ __('Sulge') }}">{{ __('Sulge') }}</button></form>
            </dialog>
        @endforeach
    </section>
@endif

{{-- Призыв к действию с маскотом --}}
<section class="mx-auto max-w-6xl px-6 pb-16">
    <div class="reveal paper grid items-center gap-8 overflow-hidden rounded-box p-8 md:grid-cols-[1fr_auto] md:p-12">
        <div>
            <h2 class="font-display text-3xl font-bold">{{ __('Valmis proovima?') }}</h2>
            <p class="mt-3 max-w-prose">{{ __('Vali endale sobiv tund ja broneeri koht mõne klikiga.') }}</p>
            <a href="{{ route('booking.create') }}" class="btn btn-primary mt-6">{{ __('Broneeri tund') }}</a>
        </div>
        <div class="mx-auto h-40 w-40 md:h-52 md:w-52">
            <x-picture name="mascot" :alt="__('Zen Co. maskott — rahulik kass')" sizes="208px"
                       width="960" height="960" class="h-full w-full object-contain" />
        </div>
    </div>
</section>
@endsection