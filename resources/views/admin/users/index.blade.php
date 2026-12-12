@extends('layouts.app')
@section('title', __('Kasutajad — haldus'))

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Kasutajad') }}</h1>

    <form method="GET" action="{{ route('admin.users.index') }}" class="mt-4 flex gap-2">
        <input type="search" name="q" value="{{ request('q') }}" class="input w-full max-w-sm"
               placeholder="{{ __('Otsi nime või e-posti järgi') }}" aria-label="{{ __('Otsing') }}">
        <button class="btn btn-primary">{{ __('Rakenda') }}</button>
    </form>

    <div class="mt-6 overflow-x-auto">
        <table class="table bg-base-200">
            <thead>
                <tr>
                    <th>{{ __('Nimi') }}</th><th>{{ __('E-post') }}</th><th>{{ __('Registreeritud') }}</th>
                    <th>{{ __('Broneeringud') }}</th><th>{{ __('Roll') }}</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                @php($isSelf = $user->is(auth()->user()))
                <tr>
                    <td>{{ $user->name }} @if ($isSelf)<span class="text-xs opacity-70">{{ __('(sina)') }}</span>@endif</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->format('d.m.Y') }}</td>
                    <td>{{ $user->bookings_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="role" class="select select-sm" aria-label="{{ __('Roll') }}" @disabled($isSelf)>
                                <option value="user" @selected($user->role === 'user')>{{ __('Kasutaja') }}</option>
                                <option value="admin" @selected($user->role === 'admin')>{{ __('Administraator') }}</option>
                            </select>
                            <button class="btn btn-sm" @disabled($isSelf)>{{ __('Salvesta') }}</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm(@js(__('Kustuta kasutaja koos broneeringutega?')))">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-error" @disabled($isSelf)>{{ __('Kustuta') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">{{ __('Kasutajaid ei leitud.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</div>
@endsection