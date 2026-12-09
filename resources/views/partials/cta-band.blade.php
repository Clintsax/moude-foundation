{{-- Shared closing CTA band --}}
<section class="py-16 bg-brand relative overflow-hidden">
    <div class="absolute -top-16 -left-16 w-64 h-64 rounded-full bg-white/5"></div>
    <div class="absolute -bottom-20 -right-20 w-80 h-80 rounded-full bg-ink/10"></div>
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 text-center" data-reveal="scale">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white text-balance">Changing Lives. Restoring Hope. Building a Better Future.</h2>
        <p class="mt-3 text-white/85 leading-relaxed">Together, we can reach more communities and bring hope to more people. Be part of the change.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-4">
            <a href="{{ route('get-involved') }}" class="inline-flex items-center gap-2 bg-white text-brand hover:bg-cream text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all hover:scale-105 shadow-lift">
                Get Involved
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('donate') }}" class="inline-flex items-center gap-2 border-2 border-white/50 hover:border-white text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-colors">
                Support Our Mission
            </a>
        </div>
    </div>
</section>
