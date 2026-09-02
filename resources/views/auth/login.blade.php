@extends('layouts.auth')

@section('title', 'Log In')

@section('content')
<div class="w-full max-w-[360px]">
    <div class="rounded-2xl bg-white p-7 shadow-[0_1px_3px_rgba(16,24,40,0.1),0_1px_2px_rgba(16,24,40,0.06)] sm:p-8">
        <h1 class="text-[26px] font-bold leading-tight text-[var(--color-ink)]">Sign in</h1>

        <div class="mt-6">
            <x-google-button label="Sign in with Google" :href="route('google.redirect')" />
        </div>

        <div class="my-6 flex items-center gap-3 text-xs text-[var(--color-muted)]">
            <span class="h-px flex-1 bg-[var(--color-field)]"></span>
            or with
            <span class="h-px flex-1 bg-[var(--color-field)]"></span>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 px-3 py-2 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <x-text-field name="email" label="Email" type="email" placeholder="you@company.com"
                autocomplete="email" required />

            <div>
                <x-text-field name="password" label="Password" type="password" placeholder="••••••••"
                    autocomplete="current-password" required />
                <div class="mt-1.5 text-right">
                    <a href="#" class="text-xs font-medium text-[var(--color-brand)] hover:underline">Forgot password?</a>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-[var(--color-muted)]">
                <input type="checkbox" name="remember"
                    class="h-4 w-4 rounded border-[var(--color-field)] text-[var(--color-brand)] focus:ring-[var(--color-brand)]/30">
                Remember me
            </label>

            <button type="submit"
                class="h-11 w-full rounded-lg bg-[var(--color-brand)] text-sm font-medium text-white transition hover:bg-[var(--color-brand-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/40">
                Log in
            </button>
        </form>
    </div>

    <p class="mt-5 text-center text-sm text-[var(--color-muted)]">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-[var(--color-brand)] hover:underline">Register</a>
    </p>
</div>
@endsection
