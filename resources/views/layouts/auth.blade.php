<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Oova') — Oova</title>
    <link rel="stylesheet" href="{{ asset('css/oova.css') }}">
</head>
<body class="min-h-full bg-[var(--color-canvas)] font-sans text-[var(--color-ink)] antialiased">
    <div class="auth-shell flex min-h-screen flex-col">
        {{-- Header --}}
        <header class="flex items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2" aria-label="Oova home">
                <x-logo class="h-8 w-auto" />
            </a>
            <div class="relative">
                <button type="button"
                    class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-[var(--color-muted)] transition hover:bg-black/5">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18" />
                    </svg>
                    EN
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex flex-1 items-start justify-center px-4 py-8 sm:py-12">
            @yield('content')
        </main>

        {{-- Security note + footer --}}
        <footer class="px-4 pb-10">
            <div class="mx-auto max-w-md rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-center text-xs leading-relaxed text-amber-800">
                <span class="font-semibold">Oova Security Alert.</span>
                Our only official website is oova.com. Never share your login details or transfer funds outside official Oova channels.
            </div>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-xs text-[var(--color-muted)]">
                <a href="#" class="transition hover:text-[var(--color-brand)]">Help Center</a>
                <a href="#" class="transition hover:text-[var(--color-brand)]">Blog</a>
                <a href="mailto:contact.us@oova.com" class="transition hover:text-[var(--color-brand)]">contact.us@oova.com</a>
                <span>&copy; {{ date('Y') }} Oova</span>
            </div>
        </footer>
    </div>
    <script src="{{ asset('js/oova.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
