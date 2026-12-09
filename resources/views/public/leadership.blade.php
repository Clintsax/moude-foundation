@extends('layouts.app')

@section('title', 'Leadership & Governance — ' . $site->get('site_name', 'Michael Onuigweude Foundation Inc.'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Leadership & Governance',
    'subtitle' => 'An international outlook, responsible leadership, and a shared vision of humanitarian service.',
    'image' => 'images/gallery/photo-19.jpg',
])

{{-- ═══════════ GOVERNANCE INTRO ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">
        <div data-reveal="left">
            <div class="inline-flex items-center gap-2 mb-4">
                <span class="w-8 h-0.5 bg-brand rounded-full"></span>
                <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">Our Leadership</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-ink leading-tight text-balance">
                Built for Accountability. <span class="text-brand">Structured for Impact.</span>
            </h2>
            <div class="mt-6 space-y-5 text-ink-soft leading-relaxed">
                <p>
                    {{ $site->get('site_name', 'Michael Onuigweude Foundation Inc.') }} is being developed with an international outlook and a commitment to responsible leadership.
                </p>
                <p>
                    Our planned governance structure includes <strong class="text-ink">seven directors</strong>, based in different countries, working together toward one shared vision of humanitarian service and community development. The board will provide strategic direction, oversight and accountability.
                </p>
                <p>
                    As our legal incorporation in Georgia, United States is finalized, the foundation's governance appointments will be confirmed and published here — because transparency begins with leadership.
                </p>
            </div>
        </div>
        <div data-reveal="right">
            <div class="grid grid-cols-2 gap-4">
                @foreach([
                    ['Strategic Direction', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['Oversight', 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
                    ['Accountability', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                    ['Transparency', 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3'],
                ] as [$label, $path])
                    <div class="bg-cream rounded-2xl p-6 flex flex-col items-center text-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-brand flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                        </div>
                        <span class="font-bold text-ink text-sm">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ FOUNDER ═══════════ --}}
<section class="py-20 lg:py-28 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Founder',
            'title' => 'The Vision Behind',
            'accent' => 'the Foundation',
        ])
        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-5 gap-10 items-center" data-reveal="up">
            <div class="md:col-span-2">
                <div class="relative">
                    <div class="rounded-3xl bg-gradient-to-br from-brand to-brand-dark aspect-[4/5] flex items-center justify-center overflow-hidden shadow-lift">
                        <svg class="w-24 h-24 text-white/40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div class="absolute -z-10 -bottom-4 -right-4 w-32 h-32 rounded-full bg-gold/30"></div>
                    <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur rounded-xl px-4 py-3 text-center">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Photograph to be published</p>
                    </div>
                </div>
            </div>
            <div class="md:col-span-3">
                <h3 class="text-2xl sm:text-3xl font-extrabold text-ink">Ikechukwu Udeh</h3>
                <p class="mt-1 text-brand font-bold uppercase tracking-wider text-xs">Founder</p>
                <div class="mt-5 space-y-4 text-ink-soft leading-relaxed">
                    <p>
                        {{ $site->get('site_name', 'Michael Onuigweude Foundation Inc.') }} was founded by Ikechukwu Udeh with a desire to make a meaningful difference in the lives of people who need help the most.
                    </p>
                    <p>
                        The founder's vision is to establish a charitable institution that extends compassion beyond borders and creates meaningful opportunities for people in need — an institution built on dignity, accountability and the belief that humanity is strongest when it cares for its most vulnerable.
                    </p>
                </div>
                <div class="mt-6 bg-white rounded-2xl p-5 border-l-4 border-brand shadow-sm">
                    <p class="font-semibold text-ink italic leading-relaxed">"What began as a vision to help those in need is being developed into an organized charitable institution with a broader international mission."</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════ GOVERNANCE STRUCTURE ═══════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Governance Structure',
            'title' => 'Planned Offices of',
            'accent' => 'the Foundation',
            'subtext' => 'Names, photographs, biographies and titles will be supplied and approved before publication.',
        ])
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Founder & President', 'Vision, mission and overall direction of the foundation.'],
                ['Board Chairperson', 'Leadership of the board of directors and governance oversight.'],
                ['Executive Director', 'Day-to-day operations and program implementation.'],
                ['Directors', 'Seven directors across different countries, providing strategic guidance.'],
            ] as [$role, $desc])
                <div class="bg-cream rounded-2xl p-7 text-center" data-reveal="up">
                    <div class="w-16 h-16 mx-auto rounded-full bg-white border-2 border-dashed border-brand/40 flex items-center justify-center">
                        <svg class="w-7 h-7 text-brand/50" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <h3 class="mt-4 font-extrabold text-ink">{{ $role }}</h3>
                    <p class="mt-2 text-sm text-ink-soft leading-relaxed">{{ $desc }}</p>
                    <span class="mt-4 inline-block text-[10px] font-bold uppercase tracking-wider text-gold-dark bg-gold/15 px-3 py-1.5 rounded-full">To be announced</span>
                </div>
            @endforeach
        </div>

        @if($members->isNotEmpty())
            <div class="mt-16">
                @include('partials.section-heading', [
                    'eyebrow' => 'Confirmed Appointments',
                    'title' => 'Meet the Team',
                ])
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($members as $member)
                        <div class="bg-cream rounded-2xl overflow-hidden shadow-lift border border-ink/5" data-reveal="up">
                            <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" class="w-full h-64 object-cover">
                            <div class="p-6">
                                <h3 class="font-extrabold text-ink text-lg">{{ $member->name }}</h3>
                                <p class="text-brand font-bold uppercase tracking-wider text-xs mt-1">{{ $member->title }}</p>
                                @if($member->bio)
                                    <p class="mt-3 text-sm text-ink-soft leading-relaxed">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@include('partials.cta-band')

@endsection
