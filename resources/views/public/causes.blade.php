@extends('layouts.app')

@section('title', 'Campaigns — ' . $site->get('site_name', 'Michael Onuigweude Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Our Campaigns',
    'subtitle' => 'Focused fundraising campaigns under our four program areas — targeted appeals for specific, urgent needs.',
    'image' => 'images/gallery/photo-15.jpg',
])

<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Active Campaigns',
            'title' => 'Targeted Appeals That Need',
            'accent' => 'Your Kindness Today',
            'subtext' => 'Alongside our standing programs, these focused campaigns direct support to specific needs. Each one is a promise we have made — help us keep them all.',
        ])

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8" data-reveal-group>
            @forelse($causes as $cause)
                <div data-reveal="up">@include('partials.cause-card', ['cause' => $cause])</div>
            @empty
                <p class="col-span-full text-center text-ink-soft">Campaigns will be published here soon.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════ ASSURANCE BAND ═══════════ --}}
<section class="py-16 bg-white border-t border-cream-dark">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-1 sm:grid-cols-3 gap-8 text-center" data-reveal-group>
        @foreach([
            ['M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'Transparent Giving', 'We show our work — every outreach is documented with real photographs you can see in our gallery.'],
            ['M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm0 0v6', 'Delivered in Person', 'Our team serves on the ground. Your gift is carried by hand into the community it was meant for.'],
            ['M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'Given With Dignity', 'We serve with love, never pity. Every child and family is treated as our own.'],
        ] as [$path, $title, $text])
            <div data-reveal="up">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-soft flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                </div>
                <h3 class="font-extrabold text-ink">{{ $title }}</h3>
                <p class="mt-2 text-sm text-ink-soft leading-relaxed max-w-xs mx-auto">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

@endsection
