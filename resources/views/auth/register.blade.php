@extends('layouts.signup')

@section('title', 'Create Account')

@php
    $countries = ['Afghanistan','Albania','Algeria','Argentina','Armenia','Australia','Austria','Azerbaijan','Bahrain','Bangladesh','Belarus','Belgium','Bolivia','Brazil','Bulgaria','Cambodia','Canada','Chile','China','Colombia','Croatia','Cyprus','Czechia','Denmark','Ecuador','Egypt','Estonia','Finland','France','Georgia','Germany','Ghana','Greece','Hong Kong','Hungary','Iceland','India','Indonesia','Iraq','Ireland','Israel','Italy','Japan','Jordan','Kazakhstan','Kenya','Kuwait','Latvia','Lebanon','Lithuania','Luxembourg','Malaysia','Mexico','Moldova','Morocco','Nepal','Netherlands','New Zealand','Nigeria','Norway','Oman','Pakistan','Peru','Philippines','Poland','Portugal','Qatar','Romania','Saudi Arabia','Serbia','Singapore','Slovakia','Slovenia','South Africa','South Korea','Spain','Sri Lanka','Sweden','Switzerland','Taiwan','Thailand','Tunisia','Turkey','Ukraine','United Arab Emirates','United Kingdom','United States','Uruguay','Uzbekistan','Vietnam'];
    $messengers = ['WhatsApp','Telegram','Skype','Viber','WeChat','Signal','Facebook Messenger','Other'];
    $entityType = old('entity_type', 'individual');
    $businessModel = old('business_model');
    $targets = (array) old('campaign_targets', []);
    $cartIcon = '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>';
    $usersIcon = '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9"/>';
    $chartIcon = '<path d="M3 3v18h18"/><rect x="7" y="12" width="3" height="6"/><rect x="12" y="8" width="3" height="10"/><rect x="17" y="4" width="3" height="14"/>';
    $phoneIcon = '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>';
    $sendIcon = '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>';
@endphp

@section('content')
<div class="register-page">
<h1 class="text-[26px] font-bold leading-tight">Sign up</h1>

@if ($errors->any())
    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        Please review the highlighted fields and try again.
    </div>
@endif

<div class="mt-6 max-w-md">
    <x-google-button label="Continue with Google" :href="route('google.redirect')" id="google-signup" data-google-base="{{ route('google.redirect') }}" />
    <div class="my-6 flex items-center gap-3 text-xs text-[var(--color-muted)]">
        <span class="h-px flex-1 bg-[var(--color-field)]"></span>
        or fill the form
        <span class="h-px flex-1 bg-[var(--color-field)]"></span>
    </div>
</div>

<form method="POST" action="{{ route('register') }}" class="space-y-9">
    @csrf

    {{-- Account type --}}
    <section>
        <h2 class="text-base font-bold">Account type</h2>
        <div class="mt-3 grid max-w-md grid-cols-2 gap-3">
            @foreach (['individual' => 'Individual', 'company' => 'Company'] as $val => $labelText)
                <label class="group block cursor-pointer">
                    <input type="radio" name="entity_type" value="{{ $val }}" @checked($entityType === $val) required class="peer sr-only">
                    <div class="rounded-xl border border-[var(--color-field)] bg-white px-4 py-5 text-center transition hover:border-gray-400 peer-checked:border-[var(--color-brand)] peer-checked:ring-1 peer-checked:ring-[var(--color-brand)]">
                        <span class="mx-auto mb-2 flex h-5 w-5 items-center justify-center rounded-full border border-[var(--color-field)] transition group-has-[:checked]:border-[var(--color-brand)]">
                            <span class="h-2.5 w-2.5 rounded-full bg-[var(--color-brand)] opacity-0 transition group-has-[:checked]:opacity-100"></span>
                        </span>
                        <span class="text-sm font-semibold">{{ $labelText }}</span>
                    </div>
                </label>
            @endforeach
        </div>
        @error('entity_type') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </section>

    {{-- English layout notice --}}
    <div class="flex items-center gap-2.5 rounded-lg bg-[var(--color-brand)]/[0.08] px-4 py-3 text-sm text-[var(--color-brand-dark)]">
        <svg class="h-5 w-5 shrink-0 text-[var(--color-brand)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
        Fill the form using the English keyboard layout
    </div>

    {{-- Personal / Company + Contact information --}}
    <section>
        <h2 id="h-personal" class="text-base font-bold {{ $entityType === 'company' ? 'hidden' : '' }}">Personal information</h2>
        <h2 id="h-company-info" class="text-base font-bold {{ $entityType === 'company' ? '' : 'hidden' }}">Company information</h2>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div id="field-company-name" class="sm:col-span-2 {{ $entityType === 'company' ? '' : 'hidden' }}">
                <x-text-field name="company_name" label="Company name *" placeholder="Company Ltd." :required="$entityType === 'company'" />
            </div>

            <div id="field-first-name">
                <x-text-field name="first_name" label="First name *" placeholder="Jane" autocomplete="given-name" required />
            </div>
            <div id="field-last-name">
                <x-text-field name="last_name" label="Last name *" placeholder="Doe" autocomplete="family-name" required />
            </div>

            <div id="field-country">
                <x-select-field name="country" label="Country of residence *" :options="$countries" required />
            </div>
            <div id="field-city">
                <x-text-field name="city" label="City *" placeholder="City" required />
            </div>
            <div id="field-address" class="sm:col-span-2">
                <x-text-field name="address" label="Address *" placeholder="Street, building, apt." required />
            </div>

            <h2 id="h-contact" class="text-base font-bold sm:col-span-2 {{ $entityType === 'company' ? '' : 'hidden' }}">Contact information</h2>

            <div id="field-email">
                <x-text-field name="email" label="Email *" type="email" placeholder="you@company.com" autocomplete="email" required />
            </div>
            <div id="field-phone">
                <x-text-field name="phone" label="Phone" type="tel" placeholder="+44 20 8133 3312" autocomplete="tel" />
            </div>
            <div id="field-messenger">
                <x-select-field name="messenger" label="Messenger *" placeholder="Select" :options="$messengers" required />
            </div>
            <div id="field-nickname">
                <x-text-field name="messenger_nickname" label="Nickname in messenger *" placeholder="@nickname" required />
            </div>
            <div id="field-password">
                <x-text-field name="password" label="Password *" type="password" placeholder="At least 8 characters" autocomplete="new-password" required />
            </div>
            <div id="field-password-confirm">
                <x-text-field name="password_confirmation" label="Confirm password *" type="password" placeholder="Repeat password" autocomplete="new-password" required />
            </div>
        </div>
    </section>

    {{-- Experience --}}
    <section>
        <h2 class="text-base font-bold">Tell us a little about your experience</h2>

        <div class="mt-4">
            <p class="text-sm font-medium">Business model *</p>
            <div class="mt-2 space-y-3">
                <x-choice-row type="radio" name="business_model" value="affiliate" title="Affiliate"
                    description="I am an affiliate and want to promote products from CPA networks or direct advertisers"
                    :checked="$businessModel === 'affiliate'" required />
                <x-choice-row type="radio" name="business_model" value="direct_advertiser" title="Direct advertiser"
                    description="I'm a brand owner and promote my own product/services."
                    :checked="$businessModel === 'direct_advertiser'" />
                <x-choice-row type="radio" name="business_model" value="media_buying_agency" title="Media Buying Agency / CPA Network"
                    description="I represent a CPA network or media agency and promote the products of our customers"
                    :checked="$businessModel === 'media_buying_agency'" />
                <x-choice-row type="radio" name="business_model" value="telegram_owner" title="Telegram mini app or channel owner"
                    description="I want to promote my mini app or channel in Telegram"
                    :checked="$businessModel === 'telegram_owner'" />
                <x-choice-row type="radio" name="business_model" value="none" title="None of the above"
                    :checked="$businessModel === 'none'" />
            </div>
            @error('business_model') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="mt-6">
            <p class="text-sm font-medium">Campaign target *</p>
            <div class="mt-2 grid gap-3 sm:grid-cols-2">
                <x-choice-card name="campaign_targets[]" value="sales" title="Sales (deposits)" :icon="$cartIcon"
                    description="Get users to make purchases, deposits, and other valuable actions." :checked="in_array('sales', $targets)" />
                <x-choice-card name="campaign_targets[]" value="leads" title="Leads" :icon="$usersIcon"
                    description="Collect leads info through form submissions, registrations, and other actions." :checked="in_array('leads', $targets)" />
                <x-choice-card name="campaign_targets[]" value="reach" title="Reach (website traffic)" :icon="$chartIcon"
                    description="Attract a broader audience to increase website traffic or drive demand." :checked="in_array('reach', $targets)" />
                <x-choice-card name="campaign_targets[]" value="app_promotion" title="App promotion" :icon="$phoneIcon"
                    description="Increase downloads and installs of mobile applications." :checked="in_array('app_promotion', $targets)" />
                <x-choice-card name="campaign_targets[]" value="telegram_users" title="Telegram users" :icon="$sendIcon"
                    description="New users for my Telegram mini app or channel." :checked="in_array('telegram_users', $targets)" />
                <x-choice-card name="campaign_targets[]" value="other" title="Other" :checked="in_array('other', $targets)" />
            </div>
            @error('campaign_targets') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Verticals tag input --}}
        <div class="mt-6 max-w-md" id="verticals-widget">
            <label for="verticals-input" class="block text-sm font-medium">Verticals you work with *</label>
            <div class="mt-1.5 flex min-h-11 flex-wrap items-center gap-1.5 rounded-lg border border-[var(--color-field)] bg-white p-1.5 focus-within:border-[var(--color-brand)] focus-within:ring-2 focus-within:ring-[var(--color-brand)]/30">
                <span id="verticals-chips" class="contents"></span>
                <input id="verticals-input" type="text" placeholder="Start typing…"
                    class="min-w-[8rem] flex-1 border-0 bg-transparent px-1.5 py-1 text-sm focus:outline-none focus:ring-0">
            </div>
            <input type="hidden" name="verticals" id="verticals-value" value="{{ old('verticals') }}">
            <p class="mt-1 text-xs text-[var(--color-muted)]">Press Enter or comma to add. e.g. Finance, Gaming, Nutra, Sweepstakes.</p>
            @error('verticals') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- How did you know about us --}}
        <div class="mt-6 max-w-md">
            <label for="referral_source" class="block text-sm font-medium">How did you know about us? *</label>
            <textarea id="referral_source" name="referral_source" rows="3" required
                class="mt-1.5 block w-full rounded-lg border border-[var(--color-field)] bg-white px-3.5 py-2.5 text-sm transition focus:border-[var(--color-brand)] focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/30"
                placeholder="Search engine, referral, event…">{{ old('referral_source') }}</textarea>
            @error('referral_source') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Optional commentary --}}
        <div class="mt-4 max-w-md">
            <button type="button" id="toggle-commentary"
                class="flex items-center gap-1.5 text-sm font-medium text-[var(--color-brand)] hover:underline">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                Add commentary
            </button>
            <div id="commentary-wrap" class="{{ old('commentary') ? '' : 'hidden' }} mt-2">
                <textarea name="commentary" rows="3"
                    class="block w-full rounded-lg border border-[var(--color-field)] bg-white px-3.5 py-2.5 text-sm transition focus:border-[var(--color-brand)] focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/30"
                    placeholder="Anything else you'd like to share…">{{ old('commentary') }}</textarea>
            </div>
        </div>
    </section>

    {{-- Terms --}}
    <div>
        <label class="flex items-start gap-2.5 text-sm text-[var(--color-muted)]">
            <input type="checkbox" name="terms" value="1" @checked(old('terms')) required
                class="mt-0.5 h-4 w-4 rounded border-[var(--color-field)] text-[var(--color-brand)] focus:ring-[var(--color-brand)]/30">
            <span>I accept the <a href="#" class="font-medium text-[var(--color-brand)] hover:underline">terms and conditions</a></span>
        </label>
        @error('terms') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <button type="submit"
            class="h-11 w-full max-w-md rounded-lg bg-[var(--color-brand)] text-sm font-semibold text-white transition hover:bg-[var(--color-brand-hover)] focus:outline-none focus:ring-2 focus:ring-[var(--color-brand)]/40">
            Sign up
        </button>
    </div>

    <p class="text-sm text-[var(--color-muted)]">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-[var(--color-brand)] hover:underline">Sign In</a>
    </p>

    {{-- Multi-account note --}}
    <div class="border-t border-[var(--color-field)] pt-6 text-center">
        <p class="text-sm font-bold">Don't use a multi-account</p>
        <p class="mx-auto mt-1.5 max-w-lg text-xs leading-relaxed text-[var(--color-muted)]">
            Registration of multiple accounts per one person without prior approval is not allowed.
            If you need to open another account for business purposes, please contact
            <a href="mailto:contact.us@oova.com" class="text-[var(--color-brand)] hover:underline">contact.us@oova.com</a>.
        </p>
    </div>
</form>
</div>
@endsection

@push('scripts')
<script>
    // Switch fields/headings between Individual and Company, and keep the Google link in sync
    (function () {
        const link = document.getElementById('google-signup');
        const base = link ? link.dataset.googleBase : null;

        const setOrder = (id, order) => {
            const el = document.getElementById(id);
            if (el) el.style.order = order;
        };
        const show = (id, visible) => {
            const el = document.getElementById(id);
            if (el) el.classList.toggle('hidden', !visible);
        };

        const individualOrder = {
            'field-first-name': 1, 'field-last-name': 2, 'field-country': 3, 'field-city': 4,
            'field-address': 5, 'field-email': 6, 'field-phone': 7, 'field-messenger': 8,
            'field-nickname': 9, 'field-password': 10, 'field-password-confirm': 11,
        };
        const companyOrder = {
            'field-company-name': 1, 'field-country': 2, 'field-city': 3, 'field-address': 4,
            'h-contact': 5, 'field-first-name': 6, 'field-last-name': 7, 'field-email': 8,
            'field-phone': 9, 'field-messenger': 10, 'field-nickname': 11,
            'field-password': 12, 'field-password-confirm': 13,
        };

        function apply(mode) {
            const company = mode === 'company';
            show('h-personal', !company);
            show('h-company-info', company);
            show('h-contact', company);
            show('field-company-name', company);

            const map = company ? companyOrder : individualOrder;
            Object.entries(map).forEach(([id, o]) => setOrder(id, o));

            const cn = document.querySelector('[name="company_name"]');
            if (cn) cn.required = company;

            if (link && base) {
                link.href = base + '?entity_type=' + encodeURIComponent(mode);
            }
        }

        document.querySelectorAll('input[name="entity_type"]').forEach((el) =>
            el.addEventListener('change', () => apply(el.value)));

        const checked = document.querySelector('input[name="entity_type"]:checked');
        apply(checked ? checked.value : 'individual');
    })();

    // Optional commentary toggle
    (function () {
        const btn = document.getElementById('toggle-commentary');
        const wrap = document.getElementById('commentary-wrap');
        btn?.addEventListener('click', () => wrap.classList.toggle('hidden'));
    })();

    // Verticals tag input
    (function () {
        const input = document.getElementById('verticals-input');
        const chips = document.getElementById('verticals-chips');
        const hidden = document.getElementById('verticals-value');
        if (!input) return;
        let tags = (hidden.value || '').split(',').map((s) => s.trim()).filter(Boolean);

        function render() {
            chips.innerHTML = '';
            tags.forEach((tag, i) => {
                const el = document.createElement('span');
                el.className = 'inline-flex items-center gap-1 rounded-md bg-[var(--color-brand)]/10 px-2 py-1 text-xs font-medium text-[var(--color-brand-dark)]';
                el.textContent = tag;
                const x = document.createElement('button');
                x.type = 'button';
                x.className = 'text-[var(--color-brand)] hover:text-red-500';
                x.textContent = '×';
                x.addEventListener('click', () => { tags.splice(i, 1); commit(); });
                el.appendChild(x);
                chips.appendChild(el);
            });
            hidden.value = tags.join(', ');
        }
        function commit() { render(); }
        function add(val) {
            val = val.trim().replace(/,$/, '');
            if (val && !tags.includes(val)) { tags.push(val); commit(); }
            input.value = '';
        }
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); add(input.value); }
            else if (e.key === 'Backspace' && !input.value && tags.length) { tags.pop(); commit(); }
        });
        input.addEventListener('blur', () => { if (input.value.trim()) add(input.value); });
        render();
    })();
</script>
@endpush
