@extends('layouts.app')

@section('title', $cause->title . ' — ' . $site->get('site_name', 'Michael Onuigweudeh Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => $cause->title,
    'subtitle' => $cause->excerpt,
    'image' => str_starts_with($cause->image ?? '', 'images/') ? $cause->image : 'images/gallery/photo-15.jpg',
    'crumb' => 'Causes',
])

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2" data-reveal="up">
            <div class="rounded-3xl overflow-hidden shadow-lift">
                <img src="{{ $cause->imageUrl() }}" alt="{{ $cause->title }}" class="w-full h-[420px] object-cover">
            </div>

            <div class="mt-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink">About This Cause</h2>
                <div class="mt-5 space-y-5 text-ink-soft leading-relaxed">
                    @foreach(explode("\n", $cause->description ?? '') as $paragraph)
                        @if(trim($paragraph))
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="lg:col-span-1" data-reveal="right">
            <div class="lg:sticky lg:top-28 space-y-6">
                <div class="bg-cream rounded-3xl p-7 shadow-warm">
                    <div class="flex items-end justify-between mb-2">
                        <div>
                            <div class="text-3xl font-extrabold text-brand">₦{{ number_format((float) $cause->raised_amount) }}</div>
                            <div class="text-xs font-bold uppercase tracking-wider text-ink-soft mt-1">raised of ₦{{ number_format((float) $cause->goal_amount) }} goal</div>
                        </div>
                        <div class="text-2xl font-extrabold text-ink">{{ $cause->percent() }}%</div>
                    </div>
                    <div class="h-3 bg-white rounded-full overflow-hidden mt-4">
                        <div class="progress-fill h-full bg-gradient-to-r from-brand to-brand-light rounded-full" data-progress="{{ $cause->percent() }}"></div>
                    </div>
                    <a href="{{ route('donate') }}" class="btn-sweep mt-6 flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all hover:scale-[1.03] shadow-lift">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        Donate to This Cause
                    </a>
                    <p class="mt-4 text-xs text-ink-soft text-center leading-relaxed">Bank transfer details are on the donate page — mention "{{ $cause->title }}" in your transfer note.</p>
                </div>

                <div class="bg-ink rounded-3xl p-7 text-center">
                    <svg class="w-10 h-10 mx-auto text-gold mb-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    <p class="text-white font-bold leading-relaxed">Every gift, big or small, reaches the community it was meant for.</p>
                </div>
            </div>
        </aside>
    </div>
</section>

{{-- Other causes --}}
@if($others->count())
<section class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        @include('partials.section-heading', [
            'eyebrow' => 'Keep Giving',
            'title' => 'Other Causes That',
            'accent' => 'Need Your Heart',
        ])
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-4xl mx-auto" data-reveal-group>
            @foreach($others as $other)
                <div data-reveal="up">@include('partials.cause-card', ['cause' => $other])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
