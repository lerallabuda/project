@extends('layouts.app')
@section('title', __('Sõnumid — haldus'))

@section('content')
<div class="mx-auto max-w-6xl p-6">
    <h1 class="text-3xl font-bold">{{ __('Sõnumid') }}</h1>

    <div class="mt-4 join">
        <a href="{{ route('admin.messages.index') }}" class="btn join-item {{ request('status') ? '' : 'btn-active' }}">{{ __('Kõik') }}</a>
        @foreach (\App\Models\ContactMessage::STATUS_LABELS as $value => $label)
            <a href="{{ route('admin.messages.index', ['status' => $value]) }}"
               class="btn join-item {{ request('status') === $value ? 'btn-active' : '' }}">{{ __($label) }}</a>
        @endforeach
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="table bg-base-200">
            <thead>
                <tr><th>{{ __('Saadetud') }}</th><th>{{ __('Saatja') }}</th><th>{{ __('Teema') }}</th><th>{{ __('Staatus') }}</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($messages as $msg)
                <tr>
                    <td>{{ $msg->created_at->format('d.m.Y, H:i') }}</td>
                    <td>{{ $msg->name }}<br><span class="text-xs opacity-70">{{ $msg->email }}</span></td>
                    <td>{{ $msg->subject }}</td>
                    <td>
                        <span class="badge {{ ['new' => 'badge-warning', 'read' => 'badge-ghost', 'replied' => 'badge-success'][$msg->status] ?? 'badge-ghost' }}">
                            {{ $msg->statusLabel() }}
                        </span>
                    </td>
                    <td><a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-sm">{{ __('Ava') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">{{ __('Sõnumeid pole.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $messages->links() }}</div>
</div>
@endsection