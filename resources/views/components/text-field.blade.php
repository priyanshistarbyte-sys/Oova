@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'autocomplete' => null,
    'required' => false,
])

@php
    $base = 'block w-full rounded-lg border bg-white px-3.5 text-sm text-[var(--color-ink)] placeholder:text-gray-400 transition focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/30 focus:border-[var(--color-brand)]';
    $height = $type === 'password' ? 'h-11 pr-11' : 'h-11';
    $borderState = $errors->has($name)
        ? 'border-red-400 focus:border-red-400 focus:ring-red-200'
        : 'border-[var(--color-field)]';
    $inputClass = trim("$base $height $borderState");
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-[var(--color-ink)]">
            {{ $label }}
        </label>
    @endif

    @if ($type === 'password')
        <div class="relative">
            <input
                type="password"
                id="{{ $name }}"
                name="{{ $name }}"
                @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                @if($required) required @endif
                placeholder="{{ $placeholder }}"
                {{ $attributes->merge(['class' => $inputClass]) }}
            >
            <button type="button" tabindex="-1" data-toggle-password
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-[var(--color-muted)] transition hover:text-[var(--color-ink)]"
                aria-label="Show password">
                <svg data-eye class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg data-eye-off class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3l18 18M10.6 10.6a3 3 0 0 0 4.2 4.2M9.9 5.2A9.5 9.5 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/></svg>
            </button>
        </div>
    @else
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if($required) required @endif
            placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => $inputClass]) }}
        >
    @endif

    @error($name)
        <p class="text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
