@extends('layouts.app')
@section('title', 'Занятия')
@section('description', 'Каталог занятий йоги Zen Co.: фильтр по уровню, инструктору и цене.')

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <h1 class="text-4xl font-bold">Занятия</h1>

    <form method="GET" action="{{ route('classes.index') }}" class="mt-6 grid gap-3 md:grid-cols-5">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Поиск" aria-label="Поиск" class="input w-full md:col-span-2">

        <select name="level" aria-label="Уровень" class="select w-full">
            <option value="">Любой уровень</option>
            @foreach (\App\Models\YogaClass::LEVEL_LABELS as $value => $label)
                <option value="{{ $value }}" @selected(request('level') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="instructor" aria-label="Инструктор" class="select w-full">
            <option value="">Все инструкторы</option>
            @foreach ($instructors as $instructor)
                <option value="{{ $instructor->id }}" @selected((string) request('instructor') === (string) $instructor->id)>{{ $instructor->name }}</option>
            @endforeach
        </select>

        <select name="sort" aria-label="Сортировка" class="select w-full">
            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Сначала новые</option>
            <option value="price_asc" @selected(request('sort') === 'price_asc')>Цена ↑</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Цена ↓</option>
            <option value="duration" @selected(request('sort') === 'duration')>По длительности</option>
        </select>

        <div class="flex gap-2 md:col-span-5">
            <button class="btn btn-primary">Применить</button>
            <a href="{{ route('classes.index') }}" class="btn btn-ghost">Сбросить</a>
        </div>
    </form>

    @if ($classes->isEmpty())
        <p class="mt-10 text-center">Ничего не найдено. Попробуйте изменить фильтры.</p>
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
                            <span class="badge badge-outline">{{ $class->duration }} мин</span>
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