{{-- Expects: $title, $subtitle (optional), $image (optional), $crumb (optional) --}}
<section class="relative overflow-hidden bg-ink">
    <div class="absolute inset-0" data-parallax-section>
        <img src="{{ asset($image ?? 'images/gallery/photo-39.jpg') }}" alt="" class="w-full h-full object-cover opacity-30 scale-110" data-parallax="0.12">
        <div class="absolute inset-0 bg-gradient-to-r from-ink via-ink/85 to-ink/60"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-20 lg:py-28">
        <div data-reveal="up">
            <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-white/60 mb-4">
                <a href="{{ route('home') }}" class="hover:text-gold transition-colors">Home</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                <span class="text-gold">{{ $crumb ?? $title }}</span>
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight text-balance">{{ $title }}</h1>
            @if(!empty($subtitle))
                <p class="mt-4 max-w-xl text-white/70 leading-relaxed">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-brand via-gold to-brand"></div>
</section>
