@extends('layouts.app')

@section('title', 'Our Programs — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Our Programs',
    'subtitle' => 'Four pillars of humanitarian service — healthcare, education, basic necessities and emergency relief — one shared vision of dignity for all.',
    'image' => 'images/gallery/photo-09.jpg',
])

@php
$programs = [
    [
        'letter' => 'A',
        'title' => 'Healthcare and Medical Assistance',
        'intro' => 'We aim to improve access to healthcare for underserved communities by supporting medical assistance initiatives, health outreach programs and access to essential medical resources.',
        'bullets' => [
            'Medical assistance for vulnerable individuals.',
            'Community health outreach.',
            'Support for individuals who cannot afford essential medical care.',
            'Health education and awareness.',
            'Support for underserved communities and healthcare initiatives.',
        ],
        'image' => 'images/gallery/photo-11.jpg',
        'icon' => 'M4.5 12.5l3-3 3 3 5-5M12 3v18M3 12h18',
        'heart' => true,
    ],
    [
        'letter' => 'B',
        'title' => 'Education and Scholarship Support',
        'intro' => 'We believe education is one of the strongest tools for breaking the cycle of poverty.',
        'bullets' => [
            'Provide scholarships to disadvantaged students.',
            'Support children from low-income families.',
            'Assist students with educational materials.',
            'Support access to learning opportunities.',
            'Encourage academic development and lifelong learning.',
        ],
        'image' => 'images/gallery/photo-23.jpg',
    ],
    [
        'letter' => 'C',
        'title' => 'Food and Clothing Assistance',
        'intro' => 'No family should have to struggle without access to basic necessities.',
        'bullets' => [
            'Food distribution programs.',
            'Clothing donations.',
            'Assistance to low-income households.',
            'Support for vulnerable children and families.',
            'Community relief initiatives.',
        ],
        'image' => 'images/gallery/photo-31.jpg',
    ],
    [
        'letter' => 'D',
        'title' => 'Humanitarian and Emergency Assistance',
        'intro' => 'We aim to respond to the needs of individuals and communities experiencing difficult circumstances.',
        'bullets' => [
            'Emergency relief assistance.',
            'Support for displaced and vulnerable populations.',
            'Assistance to families affected by disasters.',
            'Essential supplies and basic necessities.',
            'Community recovery and support initiatives.',
        ],
        'image' => 'images/gallery/photo-17.jpg',
    ],
];
@endphp

{{-- ═══════════ PROGRAM AREAS ═══════════ --}}
@foreach($programs as $i => $program)
<section class="py-20 lg:py-24 {{ $i % 2 === 0 ? 'bg-white' : 'bg-cream' }} {{ $loop->first ? '' : '' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div class="{{ $i % 2 === 1 ? 'lg:order-2' : '' }}" data-reveal="{{ $i % 2 === 1 ? 'right' : 'left' }}">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Program {{ $program['letter'] }}</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-ink leading-tight text-balance">{{ $program['title'] }}</h2>
            <p class="mt-5 text-ink-soft leading-relaxed">{{ $program['intro'] }}</p>
            <p class="mt-4 text-sm font-bold uppercase tracking-wider text-ink">Our {{ $i < 2 ? 'intended ' : '' }}activities include:</p>
            <ul class="mt-4 space-y-3">
                @foreach($program['bullets'] as $bullet)
                    <li class="flex items-start gap-3">
                        <span class="mt-1 w-5 h-5 shrink-0 rounded-full bg-brand-soft flex items-center justify-center">
                            <svg class="w-3 h-3 text-brand" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-ink-soft leading-relaxed">{{ $bullet }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-8">
                <a href="{{ route('donate') }}" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white font-bold text-sm uppercase tracking-wider px-7 py-3.5 rounded-full transition-all hover:gap-3 shadow-lift">
                    Support This Program
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
        <div class="relative {{ $i % 2 === 1 ? 'lg:order-1' : '' }}" data-reveal="{{ $i % 2 === 1 ? 'left' : 'right' }}">
            <img src="{{ asset($program['image']) }}" alt="{{ $program['title'] }}" class="rounded-3xl object-cover h-[420px] w-full shadow-lift">
            <div class="absolute -z-10 {{ $i % 2 === 1 ? '-right-8' : '-left-8' }} -bottom-8 w-40 h-40 rounded-full bg-brand-soft"></div>
        </div>
    </div>
</section>
@endforeach

{{-- ═══════════ ACTIVE CAMPAIGNS ═══════════ --}}
@if($campaigns->isNotEmpty())
<section class="py-20 lg:py-28 bg-ink relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-brand/10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative">
        <div class="max-w-2xl mb-12" data-reveal="up">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-gold rounded-full"></span>
                <span class="text-gold font-bold uppercase tracking-[0.2em] text-xs">Active Campaigns</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight text-balance">Targeted Appeals Under Our Programs</h2>
            <p class="mt-4 text-white/70 leading-relaxed">Alongside our standing programs, we run focused campaigns that direct support to specific, urgent needs.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($campaigns as $cause)
                @include('partials.cause-card', ['cause' => $cause])
            @endforeach
        </div>
        <div class="mt-12 text-center" data-reveal="up">
            <a href="{{ route('causes') }}" class="inline-flex items-center gap-2 border-2 border-white/30 hover:border-gold text-white font-bold text-sm uppercase tracking-wider px-8 py-4 rounded-full transition-colors">
                View All Campaigns
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

@include('partials.cta-band')

@endsection
