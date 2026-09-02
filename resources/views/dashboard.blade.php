<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Oova</title>
    <link rel="stylesheet" href="{{ asset('css/oova.css') }}">
</head>
<body class="min-h-full bg-[var(--color-canvas)] font-sans text-[var(--color-ink)] antialiased">
    <header class="flex items-center justify-between border-b border-[var(--color-field)] bg-white px-6 py-4">
        <x-logo class="h-8 w-auto" />
        <div class="flex items-center gap-3">
        @if (in_array($user->email, (array) config('auth.admin_emails'), true))
            <a href="{{ route('admin.signups') }}"
                class="rounded-lg bg-[var(--color-brand)] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[var(--color-brand-hover)]">
                Admin panel
            </a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="rounded-lg border border-[var(--color-field)] px-4 py-2 text-sm font-medium transition hover:bg-gray-50">
                Log out
            </button>
        </form>
        </div>
    </header>

    <main class="mx-auto max-w-2xl px-6 py-16">
        <div class="rounded-2xl bg-white p-8 shadow-sm">
            <h1 class="text-2xl font-bold">Welcome, {{ $user->name }} 👋</h1>
            <p class="mt-1 text-sm text-[var(--color-muted)]">{{ $user->email }}</p>

            <dl class="mt-6 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                @php
                    $rows = [
                        'Account type' => ucfirst($user->entity_type ?? ''),
                        'Company name' => $user->company_name,
                        'Country' => $user->country,
                        'City' => $user->city,
                        'Address' => $user->address,
                        'Phone' => $user->phone,
                        'Messenger' => $user->messenger ? $user->messenger.' · '.$user->messenger_nickname : null,
                        'Business model' => $user->business_model ? ucwords(str_replace('_', ' ', $user->business_model)) : null,
                        'Campaign targets' => is_array($user->campaign_targets)
                            ? collect($user->campaign_targets)->map(fn ($t) => ucwords(str_replace('_', ' ', $t)))->implode(', ')
                            : null,
                        'Verticals' => $user->verticals,
                    ];
                @endphp
                @foreach ($rows as $label => $value)
                    @if (filled($value))
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-muted)]">{{ $label }}</dt>
                            <dd class="mt-0.5 text-sm text-[var(--color-ink)]">{{ $value }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>

            @if (filled($user->referral_source))
                <div class="mt-6 border-t border-[var(--color-field)] pt-4">
                    <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-muted)]">How they found us</dt>
                    <dd class="mt-0.5 text-sm text-[var(--color-ink)]">{{ $user->referral_source }}</dd>
                </div>
            @endif
        </div>
    </main>
    <script src="{{ asset('js/oova.js') }}" defer></script>
</body>
</html>
