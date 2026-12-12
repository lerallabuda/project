@extends('layouts.app')
@section('title', __('Tunnid — haldus'))

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">{{ __('Tunnid') }}</h1>
        <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">{{ __('Lisa tund') }}</a>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="table bg-base-200">
            <thead>
                <tr>
                    <th>{{ __('Pealkiri') }}</th><th>{{ __('Juhendaja') }}</th><th>{{ __('Tase') }}</th>
                    <th>{{ __('Hind') }}</th><th>{{ __('Seansse') }}</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($classes as $class)
                <tr>
                    <td>{{ $class->title }}</td>
                    <td>{{ $class->instructor->name }}</td>
                    <td>{{ $class->levelLabel() }}</td>
                    <td>{{ number_format($class->price, 2) }} €</td>
                    <td>{{ $class->schedules_count }}</td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm">{{ __('Muuda') }}</a>
                        <form method="POST" action="{{ route('admin.classes.destroy', $class) }}"
                              onsubmit="return confirm(@js(__('Kustuta tund koos ajakava ja broneeringutega?')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-error">{{ __('Kustuta') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">{{ __('Tunde veel pole.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $classes->links() }}</div>
</div>
@endsection