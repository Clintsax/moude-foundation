@extends('layouts.app')

@section('title', 'Contact Us — ' . $site->get('site_name', 'Michael Onuigweude Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Contact Us',
    'subtitle' => 'Questions, partnerships, volunteering — every conversation starts with a hello.',
    'image' => 'images/gallery/photo-13.jpg',
])

<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-5 gap-12">

        {{-- Info cards --}}
        <div class="lg:col-span-2 space-y-5" data-reveal="left">
            <div>
                <div class="inline-flex items-center gap-2 mb-3">
                    <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                    <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Get in Touch</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-ink leading-tight text-balance">We Would Love to <span class="text-brand">Hear From You</span></h2>
                <p class="mt-4 text-ink-soft leading-relaxed">Whether you want to volunteer at an outreach, partner with us, or simply encourage the team — our door is always open.</p>
            </div>

            @foreach([
                ['M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'Email Us', $site->get('contact_email'), 'mailto:' . $site->get('contact_email')],
                ['M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'Call Us', $site->get('contact_phone'), 'tel:' . preg_replace('/\s+/', '', $site->get('contact_phone'))],
                ['M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z', 'Find Us', $site->get('contact_address'), null],
            ] as [$path, $label, $value, $href])
                <div class="flex items-start gap-4 bg-white rounded-2xl p-5 shadow-warm hover:shadow-lift hover:-translate-y-1 transition-all duration-500">
                    <span class="shrink-0 w-12 h-12 rounded-2xl bg-brand-soft flex items-center justify-center">
                        <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </span>
                    <div>
                        <h4 class="font-extrabold text-ink text-sm uppercase tracking-wider">{{ $label }}</h4>
                        @if($href)
                            <a href="{{ $href }}" class="mt-1 text-ink-soft hover:text-brand transition-colors">{{ $value }}</a>
                        @else
                            <p class="mt-1 text-ink-soft">{{ $value }}</p>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="bg-ink rounded-2xl p-6">
                <p class="text-gold font-bold uppercase tracking-widest text-xs text-center">Two Homes, One Mission</p>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <div>
                            <p class="text-white font-bold">Operational Office</p>
                            <p class="text-white/60">Nigeria — humanitarian programs across African communities</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <div>
                            <p class="text-white font-bold">Legal Registration</p>
                            <p class="text-white/60">Georgia, United States — incorporation in progress</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="lg:col-span-3" data-reveal="right">
            <form action="{{ route('contact.store') }}" method="POST" class="bg-white rounded-3xl shadow-lift p-7 sm:p-10">
                @csrf
                <h3 class="text-2xl font-extrabold text-ink">Send Us a Message</h3>
                <p class="mt-2 text-sm text-ink-soft">We read every message personally and respond as soon as we can.</p>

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
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Full Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="Your full name">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="you@example.com">
                    </div>
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="+234 ...">
                    </div>
                    <div>
                        <label for="country" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Country</label>
                        <input type="text" id="country" name="country" value="{{ old('country') }}" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="e.g. Nigeria">
                    </div>
                </div>

                <div class="mt-5">
                    <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Subject</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="Volunteering, partnership, encouragement…">
                </div>

                <div class="mt-5">
                    <label for="message" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Your Message *</label>
                    <textarea id="message" name="message" rows="5" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors resize-none" placeholder="Write your message here…">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-sweep mt-7 w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-10 py-4 rounded-full transition-all hover:scale-[1.02] shadow-lift">
                    Send Message
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </form>
        </div>
    </div>
</section>

@endsection
