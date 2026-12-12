@extends('layouts.app')
@section('title', $contactMessage->subject)

@section('content')
<div class="mx-auto max-w-3xl p-6">
    <a href="{{ route('admin.messages.index') }}" class="link text-sm">{{ __('← Kõik sõnumid') }}</a>

    <h1 class="mt-3 text-3xl font-bold">{{ $contactMessage->subject }}</h1>
    <p class="mt-2 text-sm opacity-80">
        {{ __('Saatja') }}: {{ $contactMessage->name }} ({{ $contactMessage->email }})
        · {{ $contactMessage->created_at->format('d.m.Y, H:i') }}
    </p>

    <p class="mt-6 whitespace-pre-line rounded-box bg-base-200 p-4">{{ $contactMessage->message }}</p>

    <div class="mt-6 flex flex-wrap items-end gap-4">
        <a href="mailto:{{ $contactMessage->email }}?subject={{ rawurlencode('Re: ' . $contactMessage->subject) }}"
           class="btn btn-secondary">{{ __('Vasta e-postiga') }}</a>

        <form method="POST" action="{{ route('admin.messages.update', $contactMessage) }}" class="flex items-end gap-2">
            @csrf @method('PATCH')
            <div class="fieldset">
                <label for="status" class="label">{{ __('Staatus') }}</label>
                <select id="status" name="status" class="select">
                    @foreach (\App\Models\ContactMessage::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($contactMessage->status === $value)>{{ __($label) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-primary">{{ __('Muuda staatust') }}</button>
        </form>

        <form method="POST" action="{{ route('admin.messages.destroy', $contactMessage) }}"
              onsubmit="return confirm(@js(__('Kustuta sõnum?')))">
            @csrf @method('DELETE')
            <button class="btn btn-error btn-outline">{{ __('Kustuta') }}</button>
        </form>
    </div>
</div>
@endsection