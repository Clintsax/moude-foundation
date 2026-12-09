@extends('layouts.admin')

@section('title', 'Settings')

@section('content')

@php $tab = request('tab', 'general'); @endphp

{{-- Tabs --}}
<div class="flex flex-wrap gap-2 mb-6">
    @foreach(['general' => 'General', 'impact' => 'Impact Stats', 'donations' => 'Donations & Bank', 'smtp' => 'SMTP Mail'] as $key => $label)
        <a href="{{ route('admin.settings.edit', ['tab' => $key]) }}" class="text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-colors {{ $tab === $key ? 'bg-brand text-white' : 'bg-white text-ink hover:bg-brand-soft' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="max-w-3xl">

    {{-- ─── GENERAL ─── --}}
    @if($tab === 'general')
        <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-3xl shadow-sm p-6 sm:p-8 space-y-5">
            @csrf
            <input type="hidden" name="group" value="general">
            <h2 class="font-extrabold text-ink text-lg">General Settings</h2>
            <p class="text-sm text-ink-soft -mt-3">These appear in the header, footer, and contact page across the site.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Site Name</label>
                    <input type="text" name="site_name" value="{{ $values['site_name'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ $values['site_tagline'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Contact Email</label>
                    <input type="email" name="contact_email" value="{{ $values['contact_email'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ $values['contact_phone'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Address</label>
                <input type="text" name="contact_address" value="{{ $values['contact_address'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Operational Office (Nigeria)</label>
                    <input type="text" name="office_nigeria" value="{{ $values['office_nigeria'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Lagos, Nigeria">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Legal Registration (USA)</label>
                    <input type="text" name="office_us" value="{{ $values['office_us'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Georgia, United States">
                </div>
            </div>

            <div class="border-t border-cream-dark pt-5">
                <h3 class="font-extrabold text-ink text-sm mb-4">Social Links</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach(['social_facebook' => 'Facebook URL', 'social_instagram' => 'Instagram URL', 'social_linkedin' => 'LinkedIn URL', 'social_youtube' => 'YouTube URL'] as $key => $label)
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">{{ $label }}</label>
                            <input type="text" name="{{ $key }}" value="{{ $values[$key] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="https://…">
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">Save General Settings</button>
        </form>
    @endif

    {{-- ─── DONATIONS & BANK ─── --}}
    @if($tab === 'impact')
        <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-3xl shadow-sm p-7 max-w-2xl">
            @csrf
            <input type="hidden" name="group" value="impact">
            <h3 class="font-extrabold text-ink mb-1">Impact Statistics</h3>
            <p class="text-sm text-ink-soft mb-6">These numbers power the animated counters on the homepage. Update them as the foundation grows — accuracy builds trust.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([
                    'stat_people_supported' => 'People Supported',
                    'stat_students_assisted' => 'Students Assisted',
                    'stat_healthcare_beneficiaries' => 'Healthcare Beneficiaries',
                    'stat_families_reached' => 'Families Reached',
                    'stat_communities_served' => 'Communities Served',
                ] as $key => $label)
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">{{ $label }}</label>
                        <input type="number" name="{{ $key }}" value="{{ $values[$key] }}" min="0" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                    </div>
                @endforeach
            </div>

            <button type="submit" class="mt-7 inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">
                Save Impact Stats
            </button>
        </form>
    @endif

    @if($tab === 'donations')
        <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-3xl shadow-sm p-6 sm:p-8 space-y-5">
            @csrf
            <input type="hidden" name="group" value="donations">
            <h2 class="font-extrabold text-ink text-lg">Donation & Bank Settings</h2>
            <p class="text-sm text-ink-soft -mt-3">Displayed on the donate page with copy-to-clipboard buttons.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ $values['bank_name'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Account Name</label>
                    <input type="text" name="bank_account_name" value="{{ $values['bank_account_name'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Account Number</label>
                    <input type="text" name="bank_account_number" value="{{ $values['bank_account_number'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Currency</label>
                    <input type="text" name="bank_currency" value="{{ $values['bank_currency'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="NGN">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Donate Page Intro</label>
                <textarea name="donate_intro" rows="3" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30 resize-none">{{ $values['donate_intro'] }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Notification Email</label>
                <input type="email" name="notify_email" value="{{ $values['notify_email'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                <p class="mt-1.5 text-xs text-ink/50">Pledge and contact form notifications are sent here (once SMTP is configured).</p>
            </div>

            <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">Save Donation Settings</button>
        </form>
    @endif

    {{-- ─── SMTP ─── --}}
    @if($tab === 'smtp')
        <div class="bg-white rounded-3xl shadow-sm p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="font-extrabold text-ink text-lg">SMTP Mail Settings</h2>
                    <p class="text-sm text-ink-soft mt-1">Configure outgoing email for pledge/contact notifications. Works with Gmail, Outlook, or any SMTP provider.</p>
                </div>
                @if($values['smtp_host'])
                    <span class="bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full">Configured</span>
                @else
                    <span class="bg-gold-soft text-gold text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full">Not configured</span>
                @endif
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="group" value="smtp">

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">SMTP Host</label>
                        <input type="text" name="smtp_host" value="{{ $values['smtp_host'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. smtp.gmail.com">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Port</label>
                        <input type="number" name="smtp_port" value="{{ $values['smtp_port'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="587">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Encryption</label>
                        <select name="smtp_encryption" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                            @foreach(['tls' => 'TLS', 'ssl' => 'SSL', '' => 'None'] as $val => $label)
                                <option value="{{ $val }}" {{ $values['smtp_encryption'] === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Username</label>
                        <input type="text" name="smtp_username" value="{{ $values['smtp_username'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="usually your email">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Password</label>
                        <input type="password" name="smtp_password" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="{{ $values['smtp_password'] ? '•••••••• (saved)' : 'app password' }}">
                        <p class="mt-1.5 text-xs text-ink/50">Leave blank to keep the saved password.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">From Address</label>
                        <input type="email" name="smtp_from_address" value="{{ $values['smtp_from_address'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="info@moudefoundation.org">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">From Name</label>
                        <input type="text" name="smtp_from_name" value="{{ $values['smtp_from_name'] }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="Michael Onuigweude Foundation">
                    </div>
                </div>

                <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">Save SMTP Settings</button>
            </form>

            {{-- Test email --}}
            <div class="mt-8 border-t border-cream-dark pt-6">
                <h3 class="font-extrabold text-ink text-sm">Send Test Email</h3>
                <p class="text-xs text-ink-soft mt-1">Save your settings first, then prove delivery end-to-end.</p>
                <form action="{{ route('admin.settings.test-email') }}" method="POST" class="mt-4 flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="email" name="test_recipient" required placeholder="Recipient email address" class="flex-1 bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                    <button type="submit" class="bg-ink hover:bg-brand text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full transition-colors shrink-0">Send Test</button>
                </form>
            </div>

            <div class="mt-6 bg-gold-soft border border-gold/30 rounded-2xl p-4 text-xs text-ink leading-relaxed">
                <strong>Gmail tip:</strong> use host <code class="bg-white px-1.5 py-0.5 rounded">smtp.gmail.com</code>, port <code class="bg-white px-1.5 py-0.5 rounded">587</code>, TLS, and an <em>App Password</em> (Google Account → Security → App Passwords), not your normal password.
            </div>
        </div>
    @endif
</div>

@endsection
