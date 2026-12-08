@extends('layouts.app')

@section('title', 'About Us — ' . $site->get('site_name', 'Michael Onuigweudeh Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => 'About Us',
    'subtitle' => 'The story of a family that decided love should lead — and never looked back.',
    'image' => 'images/gallery/photo-16.jpg',
])

{{-- ═══════════ OUR STORY ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">
        <div data-reveal="left">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Our Story</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-ink leading-tight text-balance">
                It Started With a Simple Conviction: <span class="text-brand">No One Should Be Forgotten</span>
            </h2>
            <div class="mt-6 space-y-5 text-ink-soft leading-relaxed">
                <p>
                    The {{ $site->get('site_name', 'Michael Onuigweudeh Foundation') }} was born from a deeply personal conviction — that in communities where children queue with empty stomachs and pupils carry their books in nylon bags, love cannot stay silent. It must act.
                </p>
                <p>
                    What started as one family's private tradition of giving has grown into organized community outreaches: feeding programs serving hundreds of children at a time, back-to-school distributions putting brand-new backpacks on young shoulders, and welfare packages reaching widows and families who carry more than anyone should alone.
                </p>
                <p>
                    Every photograph on this website is real. Every smile is earned. And every outreach ends the same way — with a community that knows it has not been forgotten.
                </p>
            </div>
            <div class="mt-8 flex items-center gap-4 bg-cream rounded-2xl p-5">
                <div class="w-14 h-14 shrink-0 rounded-full bg-brand flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                </div>
                <div>
                    <p class="font-extrabold text-ink text-lg">"For the love of humanity — let love lead."</p>
                    <p class="text-sm text-ink-soft">The words printed on every backpack we give. The words we live by.</p>
                </div>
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

{{-- ═══════════ MISSION / VISION / VALUES ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'What Drives Us',
            'title' => 'Mission, Vision &',
            'accent' => 'the Values We Live',
        ])

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8" data-reveal-group>
            <div class="bg-white rounded-3xl p-8 shadow-warm hover:shadow-lift hover:-translate-y-2 transition-all duration-500" data-reveal="up">
                <div class="w-16 h-16 rounded-2xl bg-brand text-white flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-ink mb-3">Our Mission</h3>
                <p class="text-sm text-ink-soft leading-relaxed">To feed hungry children, equip pupils for school, and care for widows and families in vulnerable communities — serving with dignity, consistency, and love that shows up in person.</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-warm hover:shadow-lift hover:-translate-y-2 transition-all duration-500" data-reveal="up">
                <div class="w-16 h-16 rounded-2xl bg-gold text-ink flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-ink mb-3">Our Vision</h3>
                <p class="text-sm text-ink-soft leading-relaxed">A community where no child goes to bed hungry, no pupil is held back by poverty, and no widow faces life alone — a community that knows how to carry its own.</p>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-warm hover:shadow-lift hover:-translate-y-2 transition-all duration-500" data-reveal="up">
                <div class="w-16 h-16 rounded-2xl bg-ink text-white flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-ink mb-3">Our Values</h3>
                <p class="text-sm text-ink-soft leading-relaxed">Dignity over pity. Presence over promises. Consistency over occasions. We serve in person, we learn names, and we come back — because love that leads never leaves.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ OBJECTIVES ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
        <div class="relative order-2 lg:order-1" data-reveal="left">
            <img src="{{ asset('images/gallery/photo-19.jpg') }}" alt="Community outreach in progress" class="rounded-3xl object-cover w-full h-[480px] shadow-lift">
            <div class="absolute -bottom-6 -right-4 sm:-right-6 bg-white rounded-2xl shadow-lift px-6 py-5 max-w-[240px]">
                <div class="text-3xl font-extrabold text-brand"><span data-count="100">0</span>%</div>
                <div class="text-xs font-bold uppercase tracking-wider text-ink-soft mt-1">of donations reach the field — we serve in person</div>
            </div>
        </div>

        <div class="order-1 lg:order-2" data-reveal="right">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Core Objectives</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-ink leading-tight text-balance">What We Are Working Toward, <span class="text-brand">Every Single Day</span></h2>

            <ul class="mt-8 space-y-5">
                @foreach([
                    ['Combat child hunger', 'Regular feeding outreaches bringing hot, nutritious meals to the children who need them most.'],
                    ['Keep pupils in school', 'Backpacks, writing materials and essentials that remove the small barriers that end big dreams.'],
                    ['Support widows & families', 'Welfare packages that put food staples and household necessities within reach.'],
                    ['Build a community of givers', 'Growing a family of donors, partners and volunteers who make the work bigger every year.'],
                ] as [$title, $text])
                    <li class="flex items-start gap-4">
                        <span class="shrink-0 w-11 h-11 rounded-2xl bg-brand-soft flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <h4 class="font-extrabold text-ink">{{ $title }}</h4>
                            <p class="mt-1 text-sm text-ink-soft leading-relaxed">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ═══════════ STATS BAND ═══════════ --}}
<section class="py-16 bg-ink relative overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100"><defs><pattern id="dots" x="0" y="0" width="8" height="8" patternUnits="userSpaceOnUse"><circle cx="1.5" cy="1.5" r="1.5" fill="white"/></pattern></defs><rect width="100" height="100" fill="url(#dots)"/></svg>
    </div>
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-4 gap-8 text-center" data-reveal-group>
        @foreach([
            ['500', 'Meals Served'],
            ['200', 'Backpacks Delivered'],
            ['50', 'Families Supported'],
            ['1000', 'Smiles & Counting'],
        ] as [$num, $label])
            <div data-reveal="up">
                <div class="text-4xl lg:text-5xl font-extrabold text-white"><span data-count="{{ $num }}">0</span><span class="text-gold">+</span></div>
                <div class="mt-2 text-xs font-bold uppercase tracking-[0.2em] text-white/60">{{ $label }}</div>
            </div>
        @endforeach
    </div>
</section>

{{-- ═══════════ CTA ═══════════ --}}
<section class="py-20 lg:py-24 bg-cream">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center" data-reveal="up">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-ink leading-tight text-balance">The Story Is Still Being Written — <span class="text-brand">Be Part of the Next Chapter</span></h2>
        <p class="mt-5 text-ink-soft leading-relaxed max-w-2xl mx-auto">Every outreach we have ever held started with someone deciding to care. That someone could be you today.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('donate') }}" class="btn-sweep inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all hover:scale-105 shadow-lift">
                Donate Now
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-ink text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full border-2 border-ink/20 hover:border-brand hover:text-brand transition-all">
                Get in Touch
            </a>
        </div>
    </div>
</section>

@endsection
