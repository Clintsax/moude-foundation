@extends('layouts.app')

@section('title', 'About Us — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'About Us',
    'subtitle' => 'A charitable institution built on compassion, integrity and respect for human dignity.',
    'image' => 'images/gallery/photo-28.jpg',
])

{{-- ═══════════ WHO WE ARE ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">
        <div data-reveal="left">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Who We Are</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-ink leading-tight text-balance">
                Improving Lives. Empowering the Vulnerable. <span class="text-brand">Creating Opportunity.</span>
            </h2>
            <div class="mt-6 space-y-5 text-ink-soft leading-relaxed">
                <p>
                    {{ $site->get('site_name', 'Michael Onuigweude Foundation Inc.') }} is a charitable nonprofit organization established with a vision of improving lives, empowering vulnerable populations and creating opportunities for underserved communities.
                </p>
                <p>
                    We recognize that millions of people face challenges accessing basic healthcare, quality education, food, clothing and other essential resources. Our foundation seeks to address these challenges through organized charitable initiatives, community development programs, humanitarian assistance and partnerships with individuals and organizations that share our vision.
                </p>
                <p>
                    Our commitment is to serve humanity with compassion, integrity, accountability and respect for human dignity. We envision a world where individuals and families are not limited by poverty, lack of opportunity or circumstances beyond their control.
                </p>
            </div>
        </div>

        <div class="relative" data-reveal="right">
            <div class="grid grid-cols-2 gap-4">
                <img src="{{ asset('images/gallery/photo-06.jpg') }}" alt="Smiling pupil with new backpack" class="rounded-3xl object-cover h-80 w-full shadow-lift">
                <img src="{{ asset('images/gallery/photo-14.jpg') }}" alt="Girl carrying food package" class="rounded-3xl object-cover h-80 w-full shadow-lift mt-8">
            </div>
            <div class="absolute -z-10 -top-8 -right-8 w-40 h-40 rounded-full bg-brand-soft"></div>
        </div>
    </div>
</section>

{{-- ═══════════ OUR STORY ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream relative overflow-hidden">
    <div class="absolute -right-16 top-16 w-44 h-44 text-brand/10 animate-float-slow pointer-events-none">
        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative">
        @include('partials.section-heading', [
            'eyebrow' => 'Our Story',
            'title' => 'A Vision to Help Those',
            'accent' => 'Who Need It Most',
        ])
        <div class="space-y-5 text-ink-soft leading-relaxed text-center sm:text-lg" data-reveal="up">
            <p>
                {{ $site->get('site_name', 'Michael Onuigweude Foundation Inc.') }} was founded by <strong class="text-ink">Ikechukwu Udeh</strong> with a desire to make a meaningful difference in the lives of people who need help the most.
            </p>
            <p>
                The foundation was inspired by the understanding that access to basic necessities, healthcare and education can transform individuals, families and entire communities.
            </p>
            <p>
                What began as a vision to help those in need is being developed into an organized charitable institution with a broader international mission. Our ambition is to build a foundation that creates lasting impact, supports communities and gives hope to future generations.
            </p>
        </div>
        <div class="mt-10 flex justify-center" data-reveal="up">
            <a href="{{ route('leadership') }}" class="inline-flex items-center gap-2 bg-ink hover:bg-brand text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-colors">
                Meet Our Leadership
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════ MISSION & VISION ═══════════ --}}
<section class="py-20 lg:py-28 bg-white" id="mission">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-ink rounded-3xl p-9 lg:p-12 relative overflow-hidden" data-reveal="left">
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-brand/20"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-2xl bg-brand flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="text-gold font-bold uppercase tracking-[0.2em] text-xs">Our Mission</span>
                <p class="mt-4 text-white/90 leading-relaxed text-lg">
                    To improve the quality of life of vulnerable and underserved individuals and communities by providing access to essential resources, healthcare assistance, educational opportunities, food, clothing and humanitarian support.
                </p>
                <p class="mt-4 text-white/60 leading-relaxed">
                    We are committed to restoring dignity, empowering individuals and creating sustainable opportunities for a better future.
                </p>
            </div>
        </div>
        <div class="bg-cream rounded-3xl p-9 lg:p-12 relative overflow-hidden" data-reveal="right">
            <div class="absolute -bottom-10 -left-10 w-40 h-40 rounded-full bg-brand/10"></div>
            <div class="relative">
                <div class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Our Vision</span>
                <p class="mt-4 text-ink leading-relaxed text-lg">
                    To build a compassionate and empowered society where everyone has access to basic necessities, healthcare, education and opportunities to live a dignified life.
                </p>
                <p class="mt-4 text-ink-soft leading-relaxed">
                    We envision a future where poverty, hardship and lack of opportunity no longer prevent individuals and families from reaching their full potential.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ CORE VALUES ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Our Core Values',
            'title' => 'The Principles That',
            'accent' => 'Guide Every Action',
        ])
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach([
                ['Compassion', 'We treat every individual with kindness, empathy and understanding.', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['Integrity', 'We uphold honesty, transparency and ethical conduct in everything we do.', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['Human Dignity', 'We believe every person deserves respect, regardless of their circumstances.', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ['Accountability', 'We are committed to responsible management of resources and charitable contributions.', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                ['Equality', 'We believe everyone deserves access to opportunities and essential support.', 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3'],
                ['Community Empowerment', 'We work toward solutions that strengthen individuals, families and communities.', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['Sustainability', 'We seek meaningful and lasting solutions rather than temporary relief alone.', 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
            ] as $i => [$value, $desc, $path])
                <div class="bg-white rounded-2xl p-7 hover:shadow-lift hover:-translate-y-1 transition-all duration-300 group" data-reveal="up" data-reveal-delay="{{ ($i % 4) * 80 }}">
                    <div class="w-12 h-12 rounded-xl bg-brand-soft flex items-center justify-center group-hover:bg-brand transition-colors">
                        <svg class="w-6 h-6 text-brand group-hover:text-white transition-colors" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </div>
                    <h3 class="mt-4 font-extrabold text-ink">{{ $value }}</h3>
                    <p class="mt-2 text-sm text-ink-soft leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach

            {{-- Motto card fills the 8th grid slot --}}
            <div class="bg-brand rounded-2xl p-7 flex flex-col justify-center" data-reveal="up" data-reveal-delay="240">
                <svg class="w-8 h-8 text-white/80 animate-heartbeat" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                <p class="mt-4 font-extrabold text-white text-lg leading-snug">"For the love of humanity… let love lead."</p>
                <p class="mt-2 text-white/70 text-sm">The words we live by.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ WHERE WE WORK ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Where We Work',
            'title' => 'An International Vision,',
            'accent' => 'Rooted in Community',
        ])
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <div class="bg-cream rounded-2xl p-8 text-center" data-reveal="up">
                <div class="w-14 h-14 mx-auto rounded-full bg-brand flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="mt-4 font-extrabold text-ink">International Vision</h3>
                <p class="mt-2 text-sm text-ink-soft leading-relaxed">A humanitarian mission that extends compassion beyond borders, with coordination across countries.</p>
            </div>
            <div class="bg-cream rounded-2xl p-8 text-center" data-reveal="up" data-reveal-delay="100">
                <div class="w-14 h-14 mx-auto rounded-full bg-brand flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="mt-4 font-extrabold text-ink">Operational Focus: Africa</h3>
                <p class="mt-2 text-sm text-ink-soft leading-relaxed">Activities focused on Nigeria and other African communities, with our main operational office in Nigeria.</p>
            </div>
            <div class="bg-cream rounded-2xl p-8 text-center" data-reveal="up" data-reveal-delay="200">
                <div class="w-14 h-14 mx-auto rounded-full bg-brand flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="mt-4 font-extrabold text-ink">Legal Registration: USA</h3>
                <p class="mt-2 text-sm text-ink-soft leading-relaxed">Legal incorporation in Georgia, United States — currently in progress as the foundation is formally established.</p>
            </div>
        </div>
    </div>
</section>

@include('partials.cta-band')

@endsection
