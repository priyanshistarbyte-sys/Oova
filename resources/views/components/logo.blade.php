@props(['class' => 'h-8 w-auto'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 132 32" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Oova">
    {{-- Propeller-style mark --}}
    <g transform="translate(0 1)">
        <circle cx="15" cy="15" r="15" fill="var(--color-brand)" />
        <path d="M15 6c3 0 5.4 1.6 6.7 4-1.9.3-3.7 1.2-5.1 2.7L15 14.2 15 6Z" fill="#fff" fill-opacity="0.95" />
        <path d="M23.9 18.6c-1.5 2.6-4.3 4.4-7.6 4.4-.6 0-1.2-.1-1.8-.2 1.2-1.5 1.9-3.4 2-5.4l.1-2 5.3 3.2Z" fill="#fff" fill-opacity="0.8" />
        <path d="M6.1 18.6C6.7 15.7 8.8 13.3 11.7 12.4c.6-.2 1.2-.3 1.9-.3-.5 1.9-.4 3.9.3 5.8l.7 1.9-8.5-1.2Z" fill="#fff" fill-opacity="0.65" />
        <circle cx="15" cy="15" r="3" fill="#fff" />
    </g>
    {{-- Wordmark --}}
    <text x="38" y="22" font-family="Roboto, sans-serif" font-size="20" font-weight="700" fill="var(--color-brand-dark)">Oova</text>
</svg>
