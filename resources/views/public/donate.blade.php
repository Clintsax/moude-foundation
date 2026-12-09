@extends('layouts.app')

@section('title', 'Donate — ' . $site->get('site_name', 'Michael Onuigweude Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Donate',
    'subtitle' => $site->get('donate_intro', 'Your generosity can change a life — every contribution has the potential to make a meaningful difference.'),
    'image' => 'images/gallery/photo-15.jpg',
])

<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- What your gift does --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16 lg:mb-20" data-reveal-group>
            @foreach([
                ['₦2,500', 'a warm meal pack', 'Feeds children at one of our community feeding outreaches.'],
                ['₦15,000', 'a full backpack', 'Puts a quality backpack and school essentials in one pupil\'s hands.'],
                ['₦50,000', 'a family welfare pack', 'Delivers food staples and essentials to a widow-led household.'],
            ] as [$amount, $label, $text])
                <div class="bg-white rounded-3xl p-7 text-center shadow-warm hover:shadow-lift hover:-translate-y-2 transition-all duration-500" data-reveal="scale">
                    <div class="text-3xl font-extrabold text-brand">{{ $amount }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-gold mt-1">{{ $label }}</div>
                    <p class="mt-3 text-sm text-ink-soft leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">

            {{-- Bank details card --}}
            <div data-reveal="left">
                <div class="bg-ink rounded-3xl overflow-hidden shadow-lift">
                    <div class="bg-brand px-8 py-6">
                        <div class="flex items-center gap-3">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <div>
                                <h3 class="text-white font-extrabold text-xl">Bank Transfer</h3>
                                <p class="text-white/80 text-xs font-semibold uppercase tracking-wider">Direct, secure, no fees deducted</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-8 space-y-5">
                        @foreach([
                            ['Bank Name', 'bank_name'],
                            ['Account Name', 'bank_account_name'],
                            ['Account Number', 'bank_account_number'],
                            ['Currency', 'bank_currency'],
                        ] as [$label, $key])
                            <div class="flex items-center justify-between gap-4 bg-white/5 rounded-2xl px-5 py-4">
                                <div class="min-w-0">
                                    <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/50">{{ $label }}</div>
                                    <div class="text-white font-extrabold text-lg truncate">{{ $site->get($key) }}</div>
                                </div>
                                <button type="button" data-copy="{{ $site->get($key) }}" data-copied-label="✓ Copied" class="shrink-0 bg-brand hover:bg-brand-dark text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">
                                    Copy
                                </button>
                            </div>
                        @endforeach
                        <p class="text-white/60 text-xs leading-relaxed">
                            After transferring, you may include your name and the cause you are supporting in the transfer narration — or simply fill the pledge form and we will watch for your gift with gratitude.
                        </p>
                    </div>
                </div>

                <div class="mt-6 bg-gold-soft border border-gold/30 rounded-2xl p-5 flex items-start gap-3">
                    <svg class="w-6 h-6 text-gold shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-ink leading-relaxed"><span class="font-bold">Every naira is accounted for.</span> Our outreaches are photographed and shared in the gallery — you will see exactly where your kindness went.</p>
                </div>
            </div>

            {{-- Pledge form --}}
            <div data-reveal="right">
                <form action="{{ route('pledge.store') }}" method="POST" class="bg-white rounded-3xl shadow-lift p-7 sm:p-10">
                    @csrf
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-11 h-11 rounded-2xl bg-brand-soft flex items-center justify-center">
                            <svg class="w-6 h-6 text-brand" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </div>
                        <h3 class="text-2xl font-extrabold text-ink">Pledge Your Gift</h3>
                    </div>
                    <p class="text-sm text-ink-soft">Tell us what you plan to give — it helps us plan the next outreach, and lets us say thank you properly.</p>

                    @if($errors->any())
                        <div class="mt-5 bg-brand-soft border border-brand/20 rounded-2xl p-4">
                            <ul class="text-sm text-brand font-medium space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>• {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="pname" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Your Name *</label>
                            <input type="text" id="pname" name="name" value="{{ old('name') }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="Full name">
                        </div>
                        <div>
                            <label for="pemail" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Email Address *</label>
                            <input type="email" id="pemail" name="email" value="{{ old('email') }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="you@example.com">
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Phone (optional)</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="+234…">
                        </div>
                        <div>
                            <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Amount ({{ $site->get('bank_currency', 'NGN') }})</label>
                            <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="0" step="any" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="e.g. 25000">
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">I want to support</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['General Foundation Support', 'Support Healthcare', 'Support Education', 'Feed a Family', 'Humanitarian Relief'] as $cat)
                                <label class="cursor-pointer">
                                    <input type="radio" name="category" value="{{ $cat }}" class="peer sr-only" {{ old('category', 'General Foundation Support') === $cat ? 'checked' : '' }}>
                                    <span class="inline-block bg-cream peer-checked:bg-brand peer-checked:text-white text-ink text-xs font-bold px-4 py-2.5 rounded-full transition-colors border-2 border-transparent peer-checked:border-brand">{{ $cat }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Quick amounts</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach([2500, 5000, 15000, 50000, 100000] as $quick)
                                <button type="button" onclick="document.getElementById('amount').value = {{ $quick }}" class="bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold px-4 py-2.5 rounded-full transition-colors">₦{{ number_format($quick) }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="pmessage" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Message (optional)</label>
                        <textarea id="pmessage" name="message" rows="3" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors resize-none" placeholder="A cause you'd like to support, or a word of encouragement…">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn-sweep mt-7 w-full inline-flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-10 py-4 rounded-full transition-all hover:scale-[1.02] shadow-lift">
                        <svg class="w-5 h-5 animate-heartbeat" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        Submit Pledge
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- Other ways to help --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Beyond Money',
            'title' => 'Other Ways to',
            'accent' => 'Change a Life',
        ])
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6" data-reveal-group>
            @foreach([
                ['Volunteer Your Time', 'Serve meals, organize distributions, play with the children. Presence is a gift too.', 'contact'],
                ['Donate Supplies', 'Backpacks, writing materials, food staples — in-kind gifts go straight into the next outreach.', 'contact'],
                ['Spread the Word', 'Share our work with your friends, family, and colleagues. Every voice multiplies the impact.', 'gallery'],
            ] as [$title, $text, $dest])
                <div class="bg-cream rounded-3xl p-8 text-center hover:shadow-lift hover:-translate-y-2 transition-all duration-500" data-reveal="up">
                    <h3 class="text-lg font-extrabold text-ink">{{ $title }}</h3>
                    <p class="mt-3 text-sm text-ink-soft leading-relaxed">{{ $text }}</p>
                    <a href="{{ route($dest) }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand hover:gap-3 transition-all">
                        Learn More
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
