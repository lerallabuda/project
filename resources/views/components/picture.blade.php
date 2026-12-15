@props(['name', 'alt' => '', 'sizes' => '100vw', 'eager' => false])
@php
    $available = collect(glob(public_path("images/{$name}-*.webp")) ?: [])
        ->map(fn ($file) => (int) preg_replace('/^.*-(\d+)\.webp$/', '$1', basename($file)))
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp
@if ($available->isNotEmpty())
    @php
        $srcset = fn (string $ext) => $available
            ->map(fn ($w) => asset("images/{$name}-{$w}.{$ext}") . " {$w}w")
            ->implode(', ');
        $largest = $available->last();
    @endphp
    <picture class="contents">
        <source type="image/avif" srcset="{{ $srcset('avif') }}" sizes="{{ $sizes }}">
        <source type="image/webp" srcset="{{ $srcset('webp') }}" sizes="{{ $sizes }}">
        <img src="{{ asset("images/{$name}-{$largest}.webp") }}"
             alt="{{ $alt }}"
             loading="{{ $eager ? 'eager' : 'lazy' }}"
             decoding="async"
             @if ($eager) fetchpriority="high" @endif
             {{ $attributes }}>
    </picture>
@endif