@extends('layouts.app')

@section('title', 'Get Involved — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Get Involved',
    'subtitle' => 'Be part of the change — creating meaningful change requires collective effort.',
    'image' => 'images/gallery/photo-13.jpg',
])

{{-- ═══════════ INTRO ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="max-w-3xl mx-auto text-center" data-reveal="up">
            <div class="inline-flex items-center justify-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Be Part of the Change</span>
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-ink leading-tight text-balance">Creating Change Requires <span class="text-brand">Collective Effort</span></h2>
            <p class="mt-5 text-ink-soft leading-relaxed">
                We welcome individuals, volunteers, organizations, professionals and partners who share our commitment to helping humanity. There are several ways to support our mission:
            </p>
        </div>

        <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Volunteer', 'Give your time, knowledge and skills to support our charitable activities.', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['Become a Partner', 'Collaborate with us on healthcare, education, humanitarian and community development initiatives.', 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9'],
                ['Support Our Programs', 'Help us expand our ability to reach underserved communities.', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['Corporate Partnerships', 'We welcome discussions with businesses and institutions interested in supporting our charitable objectives.', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ] as $i => [$title, $desc, $path])
                <div class="bg-cream rounded-2xl p-7 hover:shadow-lift transition-shadow group" data-reveal="up" data-reveal-delay="{{ $i * 100 }}">
                    <div class="w-14 h-14 rounded-2xl bg-brand flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </div>
                    <h3 class="mt-5 font-extrabold text-ink text-lg">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-ink-soft leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ INQUIRY FORM ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream" id="interest-form">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16">
        <div class="lg:col-span-2" data-reveal="left">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Register Your Interest</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-ink leading-tight text-balance">Tell Us How You'd Like to Help</h2>
            <p class="mt-5 text-ink-soft leading-relaxed">
                Whether you want to volunteer at outreaches, explore a partnership, or discuss corporate support — send us a message and our team will reach out to you.
            </p>
            <div class="mt-8 space-y-4">
                <div class="flex items-start gap-4 bg-white rounded-2xl p-5">
                    <div class="w-10 h-10 shrink-0 rounded-full bg-brand-soft flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-ink text-sm">Quick Response</p>
                        <p class="text-sm text-ink-soft mt-0.5">We read every message personally and respond as soon as possible.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4 bg-white rounded-2xl p-5">
                    <div class="w-10 h-10 shrink-0 rounded-full bg-brand-soft flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="font-bold text-ink text-sm">International Welcome</p>
                        <p class="text-sm text-ink-soft mt-0.5">Our mission is global — volunteers and partners from every country are welcome.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-3" data-reveal="right">
            <div class="bg-white rounded-3xl shadow-lift p-7 sm:p-10">
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <input type="hidden" name="form_source" value="get-involved">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="gi-name" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Full Name <span class="text-brand">*</span></label>
                            <input type="text" id="gi-name" name="name" value="{{ old('name') }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="Your full name">
                        </div>
                        <div>
                            <label for="gi-email" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Email Address <span class="text-brand">*</span></label>
                            <input type="email" id="gi-email" name="email" value="{{ old('email') }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="you@example.com">
                        </div>
                        <div>
                            <label for="gi-phone" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Phone Number</label>
                            <input type="text" id="gi-phone" name="phone" value="{{ old('phone') }}" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="+234 ...">
                        </div>
                        <div>
                            <label for="gi-country" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Country</label>
                            <input type="text" id="gi-country" name="country" value="{{ old('country') }}" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors" placeholder="e.g. Nigeria">
                        </div>
                    </div>
                    <div>
                        <label for="gi-interest" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">I would like to <span class="text-brand">*</span></label>
                        <select id="gi-interest" name="interest" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors">
                            <option value="Volunteer" {{ old('interest') === 'Volunteer' ? 'selected' : '' }}>Become a Volunteer</option>
                            <option value="Partnership" {{ old('interest') === 'Partnership' ? 'selected' : '' }}>Partner With Us</option>
                            <option value="Corporate" {{ old('interest') === 'Corporate' ? 'selected' : '' }}>Discuss a Corporate Partnership</option>
                            <option value="Program Support" {{ old('interest') === 'Program Support' ? 'selected' : '' }}>Support a Program</option>
                            <option value="Other" {{ old('interest') === 'Other' ? 'selected' : '' }}>Something Else</option>
                        </select>
                    </div>
                    <div>
                        <label for="gi-message" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Your Message <span class="text-brand">*</span></label>
                        <textarea id="gi-message" name="message" rows="5" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3.5 text-sm outline-none transition-colors resize-none" placeholder="Tell us about yourself, your skills, or how you'd like to contribute…">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-brand font-semibold">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 bg-brand hover:bg-brand-dark text-white font-bold text-sm uppercase tracking-wider px-8 py-4 rounded-full transition-all shadow-lift">
                        Send My Interest
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@include('partials.cta-band')

@endsection
