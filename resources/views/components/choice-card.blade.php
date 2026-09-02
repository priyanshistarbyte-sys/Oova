@props([
    'type' => 'checkbox',   // checkbox | radio
    'name',
    'value',
    'title',
    'description' => null,
    'icon' => null,         // svg path markup (inner <path> etc.)
    'checked' => false,
])

<label class="group block h-full cursor-pointer">
    <input type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" @checked($checked)
        {{ $attributes }}
        class="peer sr-only">
    <div class="flex h-full flex-col rounded-xl border border-[var(--color-field)] bg-white p-4 transition hover:border-gray-400 peer-checked:border-[var(--color-brand)] peer-checked:bg-[var(--color-brand)]/[0.04] peer-checked:ring-1 peer-checked:ring-[var(--color-brand)] peer-focus-visible:ring-2">
        <div class="flex items-start justify-between gap-2">
            <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $title }}</p>
            @if ($icon)
                <svg class="h-5 w-5 shrink-0 text-[var(--color-muted)] transition group-has-[:checked]:text-[var(--color-brand)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    {!! $icon !!}
                </svg>
            @endif
        </div>
        @if ($description)
            <p class="mt-1 text-xs leading-relaxed text-[var(--color-muted)]">{{ $description }}</p>
        @endif
    </div>
</label>
