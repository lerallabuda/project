@extends('layouts.app')

@section('content')
<section class="hero min-h-[60vh]">
    <div class="hero-content text-center">
        <div class="max-w-xl">
            <h1 class="text-5xl font-bold">{{ __('Leia oma tasakaal') }}</h1>
            <p class="py-6">{{ __('Zen Co. joogastuudio. Tunnid igale tasemele.') }}</p>
            <div class="flex flex-wrap justify-center gap-3">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Alusta harjutamist') }}</a>
                @else
                    <a href="{{ route('booking.create') }}" class="btn btn-primary">{{ __('Broneeri tund') }}</a>
                @endguest
                <a href="{{ route('classes.index') }}" class="btn btn-ghost">{{ __('Vaata tunde') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection