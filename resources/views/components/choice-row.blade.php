@props([
    'type' => 'radio',      // radio | checkbox
    'name',
    'value',
    'title',
    'description' => null,
    'checked' => false,
])

<label class="group block cursor-pointer">
    <input type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" @checked($checked)
        {{ $attributes }}
        class="peer sr-only">
    <div class="rounded-xl border border-[var(--color-field)] bg-white p-4 transition hover:border-gray-400 peer-checked:border-[var(--color-brand)] peer-checked:bg-[var(--color-brand)]/[0.04] peer-checked:ring-1 peer-checked:ring-[var(--color-brand)] peer-focus-visible:ring-2">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-{{ $type === 'radio' ? 'full' : 'md' }} border border-[var(--color-field)] transition group-has-[:checked]:border-[var(--color-brand)] group-has-[:checked]:bg-[var(--color-brand)]">
                @if ($type === 'radio')
                    <span class="h-2 w-2 rounded-full bg-white opacity-0 transition group-has-[:checked]:opacity-100"></span>
                @else
                    <svg class="h-3.5 w-3.5 text-white opacity-0 transition group-has-[:checked]:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6 9 17l-5-5"/></svg>
                @endif
            </span>
            <div>
                <p class="text-sm font-semibold text-[var(--color-ink)]">{{ $title }}</p>
                @if ($description)
                    <p class="mt-0.5 text-xs leading-relaxed text-[var(--color-muted)]">{{ $description }}</p>
                @endif
            </div>
        </div>
    </div>
</label>
