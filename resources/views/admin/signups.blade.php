<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup — Oova Admin</title>
    <link rel="stylesheet" href="{{ asset('css/oova.css') }}">
</head>
<body class="min-h-full bg-[var(--color-canvas)] font-sans text-[var(--color-ink)] antialiased">
    <header class="flex items-center justify-between border-b border-[var(--color-field)] bg-white px-6 py-4">
        <div class="flex items-center gap-3">
            <x-logo class="h-8 w-auto" />
            <span class="rounded-md bg-[var(--color-brand)]/10 px-2 py-0.5 text-xs font-semibold text-[var(--color-brand)]">Admin</span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-[var(--color-muted)] hover:text-[var(--color-brand)]">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-lg border border-[var(--color-field)] px-4 py-2 text-sm font-medium transition hover:bg-gray-50">Log out</button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
        {{-- Title + actions --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">Signup</h1>
                <p class="mt-1 text-sm text-[var(--color-muted)]">{{ $total }} total {{ Str::plural('registration', $total) }}</p>
            </div>
            <a href="{{ route('admin.signups.export', request()->query()) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-[var(--color-brand)] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[var(--color-brand-hover)]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Export to Excel
            </a>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.signups') }}" class="mt-6 flex max-w-md gap-2">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email, company, country…"
                class="h-11 w-full rounded-lg border border-[var(--color-field)] bg-white px-3.5 text-sm focus:border-[var(--color-brand)] focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/30">
            <button type="submit" class="h-11 rounded-lg bg-[var(--color-brand-dark)] px-4 text-sm font-medium text-white">Search</button>
            @if ($search !== '')
                <a href="{{ route('admin.signups') }}" class="flex h-11 items-center rounded-lg px-3 text-sm text-[var(--color-muted)] hover:text-[var(--color-ink)]">Clear</a>
            @endif
        </form>

        {{-- Table --}}
        <div class="mt-6 overflow-hidden rounded-xl border border-[var(--color-field)] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">
                    <thead class="border-b border-[var(--color-field)] bg-[var(--color-canvas)] text-xs uppercase tracking-wide text-[var(--color-muted)]">
                        <tr>
                            @foreach (['Registered', 'Type', 'Name', 'Company', 'Email', 'Phone', 'Location', 'Messenger', 'Business model', 'Targets', 'Verticals'] as $h)
                                <th class="whitespace-nowrap px-4 py-3 font-semibold">{{ $h }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--color-field)]">
                        @forelse ($users as $u)
                            <tr class="align-top hover:bg-[var(--color-canvas)]/60">
                                <td class="whitespace-nowrap px-4 py-3 text-[var(--color-muted)]">{{ $u->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-block rounded-md bg-[var(--color-brand)]/10 px-2 py-0.5 text-xs font-medium text-[var(--color-brand)]">{{ ucfirst($u->entity_type) }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium">{{ $u->name }}</td>
                                <td class="px-4 py-3">{{ $u->company_name ?: '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $u->email }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $u->phone ?: '—' }}</td>
                                <td class="px-4 py-3">{{ collect([$u->city, $u->country])->filter()->implode(', ') ?: '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $u->messenger ? $u->messenger.' · '.$u->messenger_nickname : '—' }}</td>
                                <td class="px-4 py-3">{{ $u->business_model ? ucwords(str_replace('_', ' ', $u->business_model)) : '—' }}</td>
                                <td class="px-4 py-3">
                                    {{ is_array($u->campaign_targets) ? collect($u->campaign_targets)->map(fn ($t) => ucwords(str_replace('_', ' ', $t)))->implode(', ') : '—' }}
                                </td>
                                <td class="px-4 py-3">{{ $u->verticals ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-12 text-center text-[var(--color-muted)]">
                                    No signup entries {{ $search !== '' ? 'match your search' : 'yet' }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5">
            {{ $users->links() }}
        </div>
    </main>
    <script src="{{ asset('js/oova.js') }}" defer></script>
</body>
</html>
