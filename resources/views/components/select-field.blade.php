@props([
    'name',
    'label' => null,
    'placeholder' => 'Select',
    'options' => [],        // ['value' => 'Label'] or ['Label', 'Label']
    'required' => false,
])

@php
    $selected = old($name);
    $borderState = $errors->has($name)
        ? 'border-red-400 focus:border-red-400 focus:ring-red-200'
        : 'border-[var(--color-field)]';
    $class = "block h-11 w-full appearance-none rounded-lg border bg-white bg-[length:18px] bg-[right_0.75rem_center] bg-no-repeat px-3.5 pr-10 text-sm text-[var(--color-ink)] transition focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/30 focus:border-[var(--color-brand)] $borderState";
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-[var(--color-ink)]">{{ $label }}</label>
    @endif

    <div class="relative">
        <select id="{{ $name }}" name="{{ $name }}" @if($required) required @endif
            {{ $attributes->merge(['class' => $class]) }}>
            <option value="" @selected(!$selected)>{{ $placeholder }}</option>
            @foreach ($options as $value => $optLabel)
                @php $val = is_int($value) ? $optLabel : $value; @endphp
                <option value="{{ $val }}" @selected($selected === (string) $val)>{{ $optLabel }}</option>
            @endforeach
        </select>
        <svg class="pointer-events-none absolute inset-y-0 right-3 my-auto h-4 w-4 text-[var(--color-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
    </div>

    @error($name)
        <p class="text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>
