{{-- Expects: $eyebrow, $title, $accent (optional), $subtext (optional), $center (optional bool) --}}
<div class="{{ ($center ?? true) ? 'text-center mx-auto' : '' }} max-w-2xl mb-12 lg:mb-16" data-reveal="up">
    <div class="inline-flex items-center gap-2 {{ ($center ?? true) ? 'justify-center' : '' }} mb-4">
        <span class="w-8 h-0.5 bg-brand rounded-full"></span>
        <span class="text-brand font-bold uppercase tracking-[0.2em] text-xs">{{ $eyebrow }}</span>
        <span class="w-8 h-0.5 bg-brand rounded-full"></span>
    </div>
    <h2 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-ink leading-tight text-balance">
        {{ $title }}@if(!empty($accent)) <span class="text-brand">{{ $accent }}</span>@endif
    </h2>
    @if(!empty($subtext))
        <p class="mt-4 text-ink-soft leading-relaxed">{{ $subtext }}</p>
    @endif
</div>
