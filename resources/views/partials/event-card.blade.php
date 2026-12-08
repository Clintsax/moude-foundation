{{-- Expects: $event --}}
<article class="group bg-white rounded-3xl overflow-hidden shadow-warm hover:shadow-lift transition-all duration-500 hover:-translate-y-2">
    <a href="{{ route('events.show', $event->slug) }}" class="block relative h-56 overflow-hidden">
        <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-ink/50 via-transparent to-transparent"></div>
        @if($event->event_date)
            <div class="absolute top-4 left-4 bg-white rounded-2xl text-center px-3.5 py-2 shadow-warm">
                <span class="block text-xl font-extrabold text-brand leading-none">{{ $event->event_date->format('d') }}</span>
                <span class="block text-[10px] font-bold uppercase tracking-wider text-ink-soft mt-1">{{ $event->event_date->format('M Y') }}</span>
            </div>
        @endif
        <span class="absolute top-4 right-4 {{ $event->status === 'upcoming' ? 'bg-gold text-ink' : 'bg-white/90 text-ink-soft' }} text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full backdrop-blur">{{ $event->status }}</span>
    </a>
    <div class="p-6">
        @if($event->location)
            <p class="flex items-center gap-1.5 text-xs text-brand font-semibold mb-2">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $event->location }}
            </p>
        @endif
        <h3 class="text-lg font-extrabold text-ink leading-snug">
            <a href="{{ route('events.show', $event->slug) }}" class="hover:text-brand transition-colors">{{ $event->title }}</a>
        </h3>
        <p class="mt-2 text-sm text-ink-soft leading-relaxed line-clamp-2">{{ $event->excerpt }}</p>
        <a href="{{ route('events.show', $event->slug) }}" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand hover:gap-3 transition-all">
            Read More
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</article>
