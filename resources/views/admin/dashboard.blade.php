@extends('layouts.app')
@section('title', __('Haldus'))

@section('content')
<div class="mx-auto max-w-5xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Haldus') }}</h1>
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('admin.classes.index') }}" class="btn btn-primary">{{ __('Halda tunde') }}</a>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">{{ __('Broneeringud') }}</a>
    </div>
</div>
@endsection