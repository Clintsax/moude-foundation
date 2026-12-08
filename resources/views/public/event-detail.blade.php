@extends('layouts.app')

@section('title', $event->title . ' — ' . $site->get('site_name', 'Michael Onuigweudeh Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => $event->title,
    'subtitle' => $event->excerpt,
    'image' => str_starts_with($event->image ?? '', 'images/') ? $event->image : 'images/gallery/photo-16.jpg',
    'crumb' => 'Events',
])

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="flex flex-wrap items-center gap-4 mb-8" data-reveal="up">
            @if($event->event_date)
                <span class="inline-flex items-center gap-2 bg-brand-soft text-brand text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $event->event_date->format('F j, Y') }}
                </span>
            @endif
            @if($event->location)
                <span class="inline-flex items-center gap-2 bg-cream text-ink text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $event->location }}
                </span>
            @endif
            <span class="inline-flex items-center gap-2 {{ $event->status === 'upcoming' ? 'bg-gold text-ink' : 'bg-ink/10 text-ink-soft' }} text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full">{{ $event->status }}</span>
        </div>

        <div class="rounded-3xl overflow-hidden shadow-lift" data-reveal="up">
            <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }}" class="w-full h-[440px] object-cover">
        </div>

        <div class="mt-10 space-y-5 text-ink-soft leading-relaxed text-lg" data-reveal="up">
            @foreach(explode("\n", $event->description ?? '') as $paragraph)
                @if(trim($paragraph))
                    <p>{{ trim($paragraph) }}</p>
                @endif
            @endforeach
        </div>

        <div class="mt-12 flex flex-wrap gap-4" data-reveal="up">
            <a href="{{ route('gallery') }}" class="btn-sweep inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-7 py-3.5 rounded-full transition-colors">
                See Photos in Gallery
            </a>
            <a href="{{ route('events') }}" class="inline-flex items-center gap-2 text-ink text-sm font-bold uppercase tracking-wider px-7 py-3.5 rounded-full border-2 border-ink/15 hover:border-brand hover:text-brand transition-all">
                ← All Events
            </a>
        </div>
    </div>
</section>

@if($others->count())
<section class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'More Love in Action',
            'title' => 'Other',
            'accent' => 'Events',
        ])
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-4xl mx-auto" data-reveal-group>
            @foreach($others as $other)
                <div data-reveal="up">@include('partials.event-card', ['event' => $other])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
