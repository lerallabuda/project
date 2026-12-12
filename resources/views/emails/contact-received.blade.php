<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<body style="font-family: Arial, sans-serif; color: #33302D; background: #F7F1E8; padding: 24px;">
    <h1 style="color: #9C543B;">{{ __('Uus sõnum kodulehelt') }}</h1>
    <p><strong>{{ __('Saatja') }}:</strong> {{ $contact->name }} ({{ $contact->email }})</p>
    <p><strong>{{ __('Teema') }}:</strong> {{ $contact->subject }}</p>
    <p><strong>{{ __('Sõnum') }}:</strong></p>
    <p>{!! nl2br(e($contact->message)) !!}</p>
</body>
</html>