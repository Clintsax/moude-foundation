@extends('layouts.app')

@section('title', 'Gallery — ' . $site->get('site_name', 'Michael Onuigweudeh Foundation'))

@section('content')

@include('partials.page-banner', [
    'title' => 'Our Gallery',
    'subtitle' => 'Real moments from real outreaches — every smile here is genuine.',
    'image' => 'images/gallery/photo-21.jpg',
])

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Filter chips --}}
        <div class="flex flex-wrap items-center justify-center gap-3 mb-12" data-reveal="up">
            <button data-filter="all" class="bg-brand text-white border-brand border-2 text-xs font-bold uppercase tracking-wider px-6 py-2.5 rounded-full transition-all hover:scale-105">All Moments</button>
            @foreach($categories as $key => $label)
                <button data-filter="{{ $key }}" class="border-2 border-ink/15 text-ink text-xs font-bold uppercase tracking-wider px-6 py-2.5 rounded-full transition-all hover:scale-105 hover:border-brand">{{ $label }}</button>
            @endforeach
        </div>

        {{-- Grid --}}
        <div class="relative grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" data-gallery-grid data-reveal-group>
            @foreach($photos as $photo)
                <div class="gallery-item group relative rounded-2xl overflow-hidden aspect-[3/4] cursor-pointer shadow-warm"
                     data-category="{{ $photo->category }}"
                     data-full="{{ $photo->imageUrl() }}"
                     data-caption="{{ $photo->caption }}"
                     data-reveal="scale">
                    <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->caption }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-4">
                        <div>
                            <span class="inline-block text-gold text-[10px] font-bold uppercase tracking-wider mb-1">{{ $categories[$photo->category] ?? ucfirst($photo->category) }}</span>
                            <p class="text-white text-sm font-semibold leading-snug">{{ $photo->caption }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lightbox --}}
<div class="lightbox fixed inset-0 z-[90] bg-ink/95 backdrop-blur-md flex items-center justify-center p-4 sm:p-10">
    <button data-lb-close class="absolute top-5 right-5 z-10 w-12 h-12 rounded-full bg-white/10 hover:bg-brand text-white flex items-center justify-center transition-colors" aria-label="Close">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <button data-lb-prev class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full bg-white/10 hover:bg-brand text-white flex items-center justify-center transition-colors" aria-label="Previous">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button data-lb-next class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-10 w-12 h-12 rounded-full bg-white/10 hover:bg-brand text-white flex items-center justify-center transition-colors" aria-label="Next">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </button>
    <figure class="max-w-3xl w-full text-center">
        <img src="" alt="" class="max-h-[75vh] w-auto mx-auto rounded-2xl shadow-lift object-contain">
        <figcaption class="lightbox-caption mt-4 text-white/80 text-sm font-medium"></figcaption>
    </figure>
</div>

{{-- CTA --}}
<section class="py-16 bg-cream text-center">
    <div class="max-w-2xl mx-auto px-4 sm:px-6" data-reveal="up">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink text-balance">These Smiles Exist Because Someone Gave. <span class="text-brand">The Next One Could Be Yours.</span></h2>
        <a href="{{ route('donate') }}" class="btn-sweep mt-7 inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all hover:scale-105 shadow-lift">
            Donate Now
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        </a>
    </div>
</section>

@endsection
