{{-- Expects: $cause --}}
<article class="group bg-white rounded-3xl overflow-hidden shadow-warm hover:shadow-lift transition-all duration-500 hover:-translate-y-2 flex flex-col">
    <a href="{{ route('causes.show', $cause->slug) }}" class="block relative h-60 overflow-hidden">
        <img src="{{ $cause->imageUrl() }}" alt="{{ $cause->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-ink/60 via-transparent to-transparent"></div>
        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-brand text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full">{{ \App\Models\GalleryPhoto::CATEGORIES[$cause->category] ?? ucfirst($cause->category) }}</span>
    </a>
    <div class="p-6 flex flex-col flex-1">
        <h3 class="text-xl font-extrabold text-ink leading-snug">
            <a href="{{ route('causes.show', $cause->slug) }}" class="hover:text-brand transition-colors">{{ $cause->title }}</a>
        </h3>
        <p class="mt-2 text-sm text-ink-soft leading-relaxed flex-1">{{ $cause->excerpt }}</p>

        <div class="mt-5">
            <div class="flex items-center justify-between text-xs font-bold mb-2">
                <span class="text-brand">{{ $cause->percent() }}% funded</span>
                <span class="text-ink-soft">Goal: ₦{{ number_format((float) $cause->goal_amount) }}</span>
            </div>
            <div class="h-2 bg-cream-dark rounded-full overflow-hidden">
                <div class="progress-fill h-full bg-gradient-to-r from-brand to-brand-light rounded-full" data-progress="{{ $cause->percent() }}"></div>
            </div>
        </div>

        <div class="mt-5 flex items-center gap-3">
            <a href="{{ route('donate') }}" class="btn-sweep flex-1 text-center bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full transition-colors">Donate</a>
            <a href="{{ route('causes.show', $cause->slug) }}" class="text-xs font-bold uppercase tracking-wider text-ink hover:text-brand transition-colors px-2 py-3">Details →</a>
        </div>
    </div>
</article>
