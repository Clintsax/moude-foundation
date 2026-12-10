@extends('layouts.app')

@section('title', $site->get('site_name', 'Michael Onuigweude Foundation') . ' — Let Love Lead')

@section('content')

{{-- ═══════════ HERO SLIDER ═══════════ --}}
<section class="relative h-[88vh] min-h-[620px] sm:min-h-[600px] max-h-[900px] overflow-hidden bg-ink" data-hero>
    @foreach($slides as $slide)
        <div class="hero-slide absolute inset-0 transition-opacity duration-1000" style="opacity: 0;">
            <div class="absolute inset-0 overflow-hidden">
                @if($loop->first && file_exists(public_path('media/hero-outreach.mp4')))
                    <video class="hero-img w-full h-full object-cover" autoplay muted loop playsinline disablepictureinpicture
                           poster="{{ asset('media/hero-outreach-poster.jpg') }}" data-hero-video>
                        <source src="{{ asset('media/hero-outreach.mp4') }}" type="video/mp4">
                    </video>
                @else
                    <img src="{{ $slide->imageUrl() }}" alt="" class="hero-img w-full h-full object-cover animate-kenburns">
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-ink/90 via-ink/55 to-ink/20"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent to-transparent"></div>
            </div>

            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 flex items-center pt-16 sm:pt-0 pb-24">
                <div class="max-w-2xl">
                    @if($slide->eyebrow)
                        <div class="hero-fade d1 inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 rounded-full px-4 py-2 mb-6">
                            <svg class="w-4 h-4 text-gold" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            <span class="text-white text-xs font-bold uppercase tracking-[0.2em]">{{ $slide->eyebrow }}</span>
                        </div>
                    @endif

                    <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white leading-[1.05] text-balance">
                        <span class="hero-line"><span>{{ $slide->heading }}</span></span>
                        @if($slide->heading_accent)
                            <span class="hero-line"><span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-light to-gold">{{ $slide->heading_accent }}</span></span>
                        @endif
                    </h1>

                    @if($slide->subtext)
                        <p class="hero-fade d2 mt-6 text-white/80 text-base sm:text-lg leading-relaxed max-w-xl">{{ $slide->subtext }}</p>
                    @endif

                    <div class="hero-fade d3 mt-8 flex flex-wrap items-center gap-4">
                        @if($slide->primary_label)
                            <a href="{{ url($slide->primary_url ?? '/donate') }}" class="btn-sweep inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all hover:scale-105 shadow-lift">
                                {{ $slide->primary_label }}
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            </a>
                        @endif
                        @if($slide->secondary_label)
                            <a href="{{ url($slide->secondary_url ?? '/about') }}" class="inline-flex items-center gap-2 text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full border-2 border-white/40 hover:bg-white hover:text-ink transition-all">
                                {{ $slide->secondary_label }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Controls --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2.5">
        @foreach($slides as $i => $slide)
            <button data-slide-dot class="h-2.5 rounded-full bg-white/40 w-3 transition-all duration-500" aria-label="Go to slide {{ $i + 1 }}"></button>
        @endforeach
    </div>

    <button data-slide-prev class="hidden md:flex absolute left-6 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full border border-white/30 text-white items-center justify-center hover:bg-white hover:text-ink transition-all" aria-label="Previous slide">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button data-slide-next class="hidden md:flex absolute right-6 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full border border-white/30 text-white items-center justify-center hover:bg-white hover:text-ink transition-all" aria-label="Next slide">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </button>

    <div class="absolute bottom-8 right-8 z-10 hidden lg:flex flex-col items-center gap-2 text-white/60">
        <span class="text-[10px] font-bold uppercase tracking-[0.25em] rotate-90 origin-center translate-y-[-8px] mb-4">Scroll</span>
        <svg class="w-5 h-5 animate-scroll-hint" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>

{{-- ═══════════ IMPACT STATS ═══════════ --}}
<section class="stats-overlap relative z-20 -mt-10 lg:-mt-16 pb-4">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-5" data-reveal-group>
            @foreach([
                [$site->get('stat_people_supported', '0'), 'People Supported', 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4m4 4a4 4 0 01-4-4m4 4v6'],
                [$site->get('stat_students_assisted', '0'), 'Students Assisted', 'M12 3L2 8l10 5 10-5-10-5zm-7 8.5V16c0 1.66 3.13 3 7 3s7-1.34 7-3v-4.5l-7 3.5-7-3.5z'],
                [$site->get('stat_healthcare_beneficiaries', '0'), 'Healthcare Beneficiaries', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                [$site->get('stat_families_reached', '0'), 'Families Reached', 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10'],
                [$site->get('stat_communities_served', '0'), 'Communities Served', 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ] as [$num, $label, $path])
                <div class="bg-white rounded-3xl shadow-lift p-6 text-center hover:-translate-y-1.5 transition-transform duration-500" data-reveal="scale">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-brand-soft flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </div>
                    <div class="text-2xl lg:text-3xl font-extrabold text-ink"><span data-count="{{ $num }}">0</span><span class="text-brand">+</span></div>
                    <div class="mt-1 text-[10px] font-bold uppercase tracking-wider text-ink-soft">{{ $label }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ WELCOME / ABOUT PREVIEW ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream relative overflow-hidden">
    <div class="absolute -left-16 top-24 w-40 h-40 text-brand/10 animate-float-slow pointer-events-none">
        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">
        <div class="relative" data-reveal="left">
            <div class="grid grid-cols-2 gap-4">
                <img src="{{ asset('images/gallery/photo-03.jpg') }}" alt="Children with new backpacks" class="rounded-3xl object-cover h-72 w-full shadow-lift mt-10">
                <img src="{{ asset('images/gallery/photo-38.jpg') }}" alt="Children eating at feeding program" class="rounded-3xl object-cover h-72 w-full shadow-lift">
            </div>
            <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 bg-white rounded-2xl shadow-lift px-6 py-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-brand flex items-center justify-center animate-heartbeat">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                </div>
                <div>
                    <div class="text-sm font-extrabold text-ink">For the Love of Humanity</div>
                    <div class="text-xs text-brand font-bold uppercase tracking-wider">Let Love Lead</div>
                </div>
            </div>
        </div>

        <div data-reveal="right">
            @include('partials.section-heading', [
                'eyebrow' => 'Welcome to ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'),
                'title' => 'Every Human Being Deserves',
                'accent' => 'a Dignified Life',
                'center' => false,
            ])
            <div class="text-ink-soft leading-relaxed -mt-8 lg:-mt-12 space-y-4">
                <p>
                    We believe that every human being deserves an opportunity to live a healthy, dignified and meaningful life, regardless of their background or financial circumstances.
                </p>
                <p>
                    Our foundation is committed to supporting vulnerable individuals, disadvantaged families and underserved communities through healthcare assistance, education, food and clothing support, and humanitarian relief.
                </p>
            </div>
            <ul class="mt-8 space-y-4">
                @foreach([
                    'Driven by compassion, humanity and the belief that meaningful change begins when people come together',
                    'Healthcare, education, food, clothing and humanitarian relief — dignity in every form',
                    'Together, we can restore hope, create opportunities and build a brighter future',
                ] as $point)
                    <li class="flex items-start gap-3">
                        <span class="shrink-0 w-6 h-6 rounded-full bg-brand-soft flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-ink font-medium">{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('about') }}" class="btn-sweep inline-flex items-center gap-2 bg-ink hover:bg-brand text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-full transition-colors">
                    Learn About Us
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 border-2 border-ink/15 hover:border-brand text-ink hover:text-brand text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full transition-colors">
                    Our Programs
                </a>
                <a href="{{ route('get-involved') }}" class="inline-flex items-center gap-2 border-2 border-ink/15 hover:border-brand text-ink hover:text-brand text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full transition-colors">
                    Get Involved
                </a>
                <a href="{{ route('donate') }}" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-full transition-colors shadow-warm">
                    Support Our Mission
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ WHAT WE DO ═══════════ --}}
<section class="py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Our Programs',
            'title' => 'Four Pillars of',
            'accent' => 'Humanitarian Service',
            'subtext' => 'Healthcare, education, basic necessities and emergency relief — one shared vision of dignity for all.',
        ])

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
            @foreach([
                [
                    'Healthcare & Medical Assistance',
                    'Medical assistance, community health outreach and support for those who cannot afford essential care.',
                    'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                    'photo-15.jpg',
                ],
                [
                    'Education & Scholarships',
                    'Scholarships for disadvantaged students, school materials and access to learning opportunities.',
                    'M12 3L2 8l10 5 10-5-10-5zm-7 8.5V16c0 1.66 3.13 3 7 3s7-1.34 7-3v-4.5l-7 3.5-7-3.5z',
                    'photo-02.jpg',
                ],
                [
                    'Food & Clothing Assistance',
                    'Food distribution, clothing donations and relief for low-income households and vulnerable children.',
                    'M3 3h18v4H3V3zm1 6h16l-1.5 10.5a2 2 0 01-2 1.5h-9a2 2 0 01-2-1.5L4 9zm6 3v4m4-4v4',
                    'photo-14.jpg',
                ],
                [
                    'Humanitarian & Emergency Relief',
                    'Emergency assistance for displaced populations, disaster-affected families and community recovery.',
                    'M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z',
                    'photo-17.jpg',
                ],
            ] as [$title, $text, $path, $img])
                <div class="group relative bg-cream rounded-3xl overflow-hidden hover:shadow-lift transition-all duration-500 hover:-translate-y-2" data-reveal="up">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('images/gallery/' . $img) }}" alt="{{ $title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-7">
                        <div class="w-14 h-14 -mt-14 mb-5 rounded-2xl bg-brand text-white flex items-center justify-center shadow-lift relative z-10 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-ink">{{ $title }}</h3>
                        <p class="mt-3 text-sm text-ink-soft leading-relaxed">{{ $text }}</p>
                        <a href="{{ route('programs') }}" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand group-hover:gap-3 transition-all">
                            Learn More
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ HOW YOU CAN HELP ═══════════ --}}
<section class="py-20 lg:py-28 bg-brand-soft/40 relative overflow-hidden">
    <div class="absolute -right-10 bottom-10 w-44 h-44 text-brand/10 animate-float pointer-events-none">
        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Give Your Helping Hand',
            'title' => 'Your Kindness Has',
            'accent' => 'a Thousand Faces',
            'subtext' => 'However you choose to show up, a child feels it. Choose the way that fits your heart.',
        ])

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-reveal-group>
            @foreach([
                ['Partner With Us', 'Organizations and institutions amplifying impact together.', 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm0 0v6', 'get-involved'],
                ['Donate', 'Every gift becomes healthcare, education, food and hope.', 'M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z', 'donate'],
                ['Sponsor a Child', 'Carry one child\'s feeding and schooling for a term.', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'donate'],
                ['Volunteer', 'Give your time, knowledge and skills to our charitable activities.', 'M7 11.5a4.5 4.5 0 109 0 4.5 4.5 0 00-9 0zM4 21v-2a5 5 0 015-5h6a5 5 0 015 5v2', 'get-involved'],
            ] as [$title, $text, $path, $dest])
                <div class="group bg-white rounded-3xl p-7 text-center shadow-warm hover:shadow-lift transition-all duration-500 hover:-translate-y-2" data-reveal="scale">
                    <div class="w-16 h-16 mx-auto rounded-full bg-brand-soft group-hover:bg-brand flex items-center justify-center transition-colors duration-500">
                        <svg class="w-8 h-8 text-brand group-hover:text-white transition-colors duration-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    </div>
                    <h3 class="mt-5 text-lg font-extrabold text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-ink-soft leading-relaxed">{{ $text }}</p>
                    <a href="{{ route($dest) }}" class="mt-5 inline-flex items-center gap-1.5 bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-colors">
                        Get Started
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════ FEATURED CAUSES ═══════════ --}}
@if($featuredCauses->count())
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Latest Causes',
            'title' => 'Where Your Giving',
            'accent' => 'Goes Right Now',
            'subtext' => 'Real programs. Real children. Real impact you can see in every photograph.',
        ])

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8" data-reveal-group>
            @foreach($featuredCauses as $cause)
                <div data-reveal="up">@include('partials.cause-card', ['cause' => $cause])</div>
            @endforeach
        </div>

        <div class="text-center mt-12" data-reveal="up">
            <a href="{{ route('causes') }}" class="inline-flex items-center gap-2 text-ink hover:text-brand text-sm font-bold uppercase tracking-wider transition-colors">
                View All Causes
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════ PARALLAX QUOTE BAND ═══════════ --}}
<section class="relative py-28 lg:py-36 overflow-hidden" data-parallax-section>
    <div class="absolute inset-0">
        <img src="{{ asset('images/gallery/photo-22.jpg') }}" alt="" class="w-full h-[130%] object-cover object-center -mt-[8%]" data-parallax="0.18">
        <div class="absolute inset-0 bg-ink/75"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 text-center" data-reveal="blur">
        <svg class="w-14 h-14 mx-auto text-gold mb-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        <blockquote class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white leading-snug text-balance">
            "We are not just serving meals and handing out backpacks — we are telling every child: <span class="text-gold">you are seen, you are loved, you matter.</span>"
        </blockquote>
        <div class="mt-8 flex items-center justify-center gap-3">
            <span class="w-10 h-0.5 bg-gold rounded-full"></span>
            <span class="text-white/70 text-sm font-semibold uppercase tracking-widest">The Heart of Our Mission</span>
            <span class="w-10 h-0.5 bg-gold rounded-full"></span>
        </div>
    </div>
</section>

{{-- ═══════════ GALLERY TEASER ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'See How We Are Making Impact',
            'title' => 'Moments of Joy,',
            'accent' => 'Captured Forever',
            'subtext' => 'Every photograph is a real moment from our outreaches — no stock images, only real smiles.',
        ])
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3" data-reveal-group>
            @foreach($teaserPhotos as $photo)
                <a href="{{ route('gallery') }}" class="group relative rounded-2xl overflow-hidden aspect-[3/4] block" data-reveal="scale">
                    <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->caption }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-brand/0 group-hover:bg-brand/40 transition-colors duration-500 flex items-center justify-center">
                        <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="text-center mt-10" data-reveal="up">
            <a href="{{ route('gallery') }}" class="btn-sweep inline-flex items-center gap-2 bg-ink hover:bg-brand text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-colors">
                Visit Our Gallery
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════ KEYWORD MARQUEE ═══════════ --}}
<section class="py-8 bg-brand overflow-hidden">
    <div class="marquee-track items-center gap-0">
        @for($i = 0; $i < 2; $i++)
            <div class="flex items-center shrink-0">
                @foreach(['Restoring Hope', 'Let Love Lead', 'Healthcare for All', 'Education for Every Child', 'For the Love of Humanity', 'Building a Better Future'] as $word)
                    <span class="text-white font-extrabold uppercase tracking-wider text-lg sm:text-xl px-6 whitespace-nowrap">{{ $word }}</span>
                    <svg class="w-5 h-5 text-gold shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                @endforeach
            </div>
        @endfor
    </div>
</section>

{{-- ═══════════ EVENTS PREVIEW ═══════════ --}}
@if($events->count())
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Our Latest Events',
            'title' => 'Love in Action,',
            'accent' => 'On the Ground',
            'subtext' => 'Outreaches where meals are served, backpacks are delivered, and communities are embraced.',
        ])

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8" data-reveal-group>
            @foreach($events as $event)
                <div data-reveal="up">@include('partials.event-card', ['event' => $event])</div>
            @endforeach
        </div>

        <div class="text-center mt-12" data-reveal="up">
            <a href="{{ route('events') }}" class="inline-flex items-center gap-2 text-ink hover:text-brand text-sm font-bold uppercase tracking-wider transition-colors">
                View All Events
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- ═══════════ DONATE CTA BANNER ═══════════ --}}
<section class="relative py-20 lg:py-28 bg-brand overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 100 100"><defs><pattern id="hearts" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><path fill="white" d="M10 16l-3.6-3.3C2.9 9.7 1 7.9 1 5.5 1 3.5 2.5 2 4.5 2c1.1 0 2.1.5 2.8 1.3L10 6l2.7-2.7C13.4 2.5 14.4 2 15.5 2 17.5 2 19 3.5 19 5.5c0 2.4-1.9 4.2-5.4 7.2L10 16z"/></pattern></defs><rect width="100" height="100" fill="url(#hearts)"/></svg>
    </div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 text-center" data-reveal="scale">
        <span class="inline-block text-gold font-bold uppercase tracking-[0.25em] text-xs mb-4">Your Kindness Brings Lasting Hope</span>
        <h2 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight text-balance">One Meal. One Backpack.<br>One Changed Life.</h2>
        <p class="mt-5 text-white/85 text-lg max-w-2xl mx-auto leading-relaxed">Join the family of givers making sure no child in our community goes hungry or uneducated. Whatever you can give matters more than you know.</p>
        <div class="mt-9 flex flex-wrap justify-center gap-4">
            <a href="{{ route('donate') }}" class="btn-sweep inline-flex items-center gap-2 bg-white text-brand hover:bg-cream text-sm font-bold uppercase tracking-wider px-9 py-4 rounded-full transition-all hover:scale-105 shadow-lift">
                <svg class="w-5 h-5 animate-heartbeat" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                Donate Now
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-white text-sm font-bold uppercase tracking-wider px-9 py-4 rounded-full border-2 border-white/50 hover:bg-white hover:text-brand transition-all">
                Become a Partner
            </a>
        </div>
    </div>
</section>

@endsection
