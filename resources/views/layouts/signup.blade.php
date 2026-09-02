<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign up') — Oova</title>
    <link rel="stylesheet" href="{{ asset('css/oova.css') }}">
</head>
<body class="min-h-full bg-white font-sans text-[var(--color-ink)] antialiased">
    <div class="signup-shell flex min-h-screen">
        {{-- Left: form column --}}
        <div class="signup-form-column flex w-full flex-col lg:w-[58%] xl:w-[60%]">
            <header class="flex items-center justify-between px-5 py-4 sm:px-10">
                <a href="{{ url('/') }}" aria-label="Oova home"><x-logo class="h-8 w-auto" /></a>
                <button type="button"
                    class="flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-[var(--color-muted)] transition hover:bg-black/5">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>
                    EN
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                </button>
            </header>

            <main class="flex-1 px-5 pb-16 sm:px-10">
                <div class="mx-auto max-w-xl">
                    @yield('content')
                </div>
            </main>
        </div>

        {{-- Right: branding panel --}}
        <aside class="signup-aside relative hidden overflow-hidden bg-gradient-to-br from-[var(--color-brand-hover)] to-[var(--color-brand)] lg:block lg:w-[42%] xl:w-[40%]">
            {{-- decorative blobs --}}
            <div class="pointer-events-none absolute -right-24 top-10 h-[420px] w-[420px] rounded-full bg-[var(--color-brand-light)]/40"></div>
            <div class="pointer-events-none absolute -left-16 bottom-24 h-72 w-72 rounded-full bg-[var(--color-brand-hover)]/60"></div>

            <div class="relative z-10 flex h-full flex-col gap-8 overflow-y-auto px-10 py-14 text-white">
                <div>
                    <h2 class="text-2xl font-bold leading-snug">Trusted by top brands &amp; affiliates.</h2>
                    <p class="mt-3 max-w-sm text-sm text-white/85">
                        Multisource advertising platform with 1&nbsp;Bln+ global audience to reach new users and grow your business.
                    </p>
                </div>

                {{-- Award badges --}}
                <div class="grid grid-cols-3 gap-3">
                    @foreach ([['Leader', 'SUMMER 2024'], ['Top Mobile Ad Networks', '2024'], ['Top Push Notifications', '2023']] as $badge)
                        <div class="rounded-xl bg-white/95 px-3 py-4 text-center text-[var(--color-brand-dark)] shadow-sm">
                            <svg class="mx-auto h-7 w-7 text-[var(--color-brand)]" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 2.9 6.3 6.9.7-5.1 4.6 1.4 6.8L12 17.8 5.9 20.4l1.4-6.8L2.2 9l6.9-.7L12 2Z"/></svg>
                            <p class="mt-2 text-[11px] font-bold leading-tight">{{ $badge[0] }}</p>
                            <p class="mt-1 text-[10px] font-medium text-[var(--color-brand)]">{{ $badge[1] }}</p>
                        </div>
                    @endforeach
                </div>

                <div>
                    <h3 class="text-lg font-bold">Performance marketers — about us.</h3>
                    <div class="mt-4 space-y-3">
                        @foreach ([
                            ['Oova is a traffic source we recommend to many customers. They offer the highest quality for a variety of verticals.', 'Kamila L.', 'Head of Marketing'],
                            ['THE best network for pop and push traffic. High volume, fast approvals, and tons of targeting options.', 'Servando S.', 'Affiliate Marketer'],
                            ['The quality of traffic is excellent, and they keep bringing out new features to make it better and better.', 'Mariano C.', 'Influencer'],
                        ] as $t)
                            <figure class="rounded-xl bg-white p-4 text-[var(--color-ink)] shadow-sm">
                                <blockquote class="text-xs leading-relaxed text-[var(--color-muted)]">“{{ $t[0] }}”</blockquote>
                                <figcaption class="mt-2 text-xs">
                                    <span class="font-bold text-[var(--color-ink)]">{{ $t[1] }}</span>
                                    <span class="text-[var(--color-muted)]"> · {{ $t[2] }}</span>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>
    </div>
    <script src="{{ asset('js/oova.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
