@extends('layouts.app')
@section('title', __('Juhendajad — haldus'))

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold">{{ __('Juhendajad') }}</h1>
        <a href="{{ route('admin.instructors.create') }}" class="btn btn-primary">{{ __('Lisa juhendaja') }}</a>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="table bg-base-200">
            <thead>
                <tr><th>{{ __('Nimi') }}</th><th>{{ __('Eriala') }}</th><th>{{ __('Tunnid') }}</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($instructors as $instructor)
                <tr>
                    <td>{{ $instructor->name }}</td>
                    <td>{{ $instructor->specialization }}</td>
                    <td>{{ $instructor->classes_count }}</td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.instructors.edit', $instructor) }}" class="btn btn-sm">{{ __('Muuda') }}</a>
                        <form method="POST" action="{{ route('admin.instructors.destroy', $instructor) }}"
                              onsubmit="return confirm(@js(__('Kustuta juhendaja?')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-error">{{ __('Kustuta') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">{{ __('Juhendajaid veel pole.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $instructors->links() }}</div>
</div>
@endsection