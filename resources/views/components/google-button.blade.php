@props([
    'label' => 'Continue with Google',
    'href' => null,
])

@php
    $classes = 'flex h-11 w-full items-center justify-center gap-3 rounded-lg border border-[var(--color-field)] bg-white px-4 text-sm font-medium text-[var(--color-ink)] transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/30';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-google-icon />
        {{ $label }}
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }}>
        <x-google-icon />
        {{ $label }}
    </button>
@endif
