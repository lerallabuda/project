@extends('layouts.app')

@section('content')
<section class="hero min-h-[60vh]">
    <div class="hero-content text-center">
        <div class="max-w-xl">
            <h1 class="text-5xl font-bold">Найди свой баланс</h1>
            <p class="py-6">Студия йоги Zen Co. Занятия для любого уровня.</p>
            <a href="{{ route('register') }}" class="btn btn-primary">Начать практику</a>
        </div>
    </div>
</section>
@endsection