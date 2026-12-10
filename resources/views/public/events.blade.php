@extends('layouts.app')

@section('title', 'Events — ' . $site->get('site_name', 'Michael Onuigweude Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Our Events',
    'subtitle' => 'Outreaches where love shows up in person — meals served, backpacks delivered, communities embraced.',
    'image' => 'images/gallery/photo-37.jpg',
])

{{-- Upcoming --}}
@if($upcoming->count())
<section class="py-20 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Mark Your Calendar',
            'title' => 'Upcoming',
            'accent' => 'Outreaches',
            'subtext' => 'Join us on the ground — volunteers and partners are always welcome.',
        ])
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" data-reveal-group>
            @foreach($upcoming as $event)
                <div data-reveal="up">@include('partials.event-card', ['event' => $event])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Past --}}
<section class="py-20 lg:py-24 {{ $upcoming->count() ? 'bg-cream' : 'bg-white' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Love in Action',
            'title' => 'Past',
            'accent' => 'Outreaches',
            'subtext' => 'Every one of these days changed lives. See what your kindness makes possible.',
        ])
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" data-reveal-group>
            @forelse($past as $event)
                <div data-reveal="up">@include('partials.event-card', ['event' => $event])</div>
            @empty
                <p class="col-span-full text-center text-ink-soft">Events will be published here soon.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Volunteer CTA --}}
<section class="py-16 bg-brand relative overflow-hidden">
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 text-center" data-reveal="scale">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white text-balance">Want to Serve at the Next Outreach?</h2>
        <p class="mt-3 text-white/85 leading-relaxed">Bring your hands, your heart, and a few hours of your time. We promise you will leave with more than you gave.</p>
        <a href="{{ route('get-involved') }}" class="mt-7 inline-flex items-center gap-2 bg-white text-brand hover:bg-cream text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all hover:scale-105 shadow-lift">
            Become a Volunteer
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>

@endsection
