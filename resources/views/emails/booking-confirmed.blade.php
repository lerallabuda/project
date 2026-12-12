<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<body style="font-family: Arial, sans-serif; color: #33302D; background: #F7F1E8; padding: 24px;">
    <h1 style="color: #9C543B;">{{ __('Zen Co. — oled registreeritud!') }}</h1>
    <p>{{ __('Tere, :name!', ['name' => $booking->user->name]) }}</p>
    <p>{{ __('Sinu broneering on kinnitatud:') }}</p>
    <ul>
        <li><strong>{{ __('Tund') }}:</strong> {{ $booking->schedule->yogaClass->title }}</li>
        <li><strong>{{ __('Kuupäev ja kellaaeg') }}:</strong> {{ $booking->schedule->starts_at->format('d.m.Y, H:i') }}</li>
        <li><strong>{{ __('Kestus') }}:</strong> {{ __(':minutes min', ['minutes' => $booking->schedule->yogaClass->duration]) }}</li>
    </ul>
    <p>{{ __('Saad broneeringu tühistada oma kontolt enne tunni algust.') }}</p>
    <p>{{ __('Kohtumiseni stuudios!') }}</p>
</body>
</html>