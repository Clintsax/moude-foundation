{{-- ─── Donation modal — opened by every /donate link, no-JS falls back to the page ─── --}}
<div class="donate-modal fixed inset-0 z-[95] invisible opacity-0 transition-all duration-300" data-donate-modal aria-hidden="true">
    <div class="donate-modal-overlay absolute inset-0 bg-ink/70 backdrop-blur-sm" data-donate-close></div>

    <div class="absolute inset-0 overflow-y-auto">
        <div class="min-h-full flex items-center justify-center p-4 sm:p-6">
            <div class="donate-modal-dialog relative w-full max-w-lg max-h-[92vh] flex flex-col bg-cream rounded-3xl shadow-lift overflow-hidden transform translate-y-6 scale-[0.97] transition-all duration-300" role="dialog" aria-modal="true" aria-label="Donate">

                {{-- Header --}}
                <div class="relative shrink-0 bg-brand text-white px-6 sm:px-8 py-6 overflow-hidden">
                    <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full bg-white/10 pointer-events-none"></div>
                    <div class="absolute -bottom-10 -left-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
                    <button data-donate-close class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/15 hover:bg-white/30 flex items-center justify-center transition-colors cursor-pointer" aria-label="Close">
                        <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <div class="flex items-center gap-3 relative">
                        <span class="w-11 h-11 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </span>
                        <div>
                            <h3 class="text-xl font-extrabold leading-tight">Make a Difference</h3>
                            <p class="text-white/80 text-xs mt-0.5">For the love of humanity… let love lead</p>
                        </div>
                    </div>
                </div>

                <div class="flex-1 min-h-0 overflow-y-auto px-6 sm:px-8 py-6" data-modal-scroll>

                    {{-- ─── Pledge form view ─── --}}
                    <div data-modal-form-view>
                        {{-- Bank details --}}
                        <div class="bg-ink text-white rounded-2xl p-5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-gold mb-3">Bank Transfer</p>
                            <div class="space-y-2.5 text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-white/60 text-xs">Bank</span>
                                    <span class="font-bold text-right">{{ $site->get('bank_name') }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-white/60 text-xs">Account Name</span>
                                    <span class="font-bold text-right">{{ $site->get('bank_account_name') }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 bg-white/10 rounded-xl px-3.5 py-2.5">
                                    <span class="font-mono font-extrabold tracking-wider text-gold">{{ $site->get('bank_account_number') }}</span>
                                    <button type="button" data-copy="{{ $site->get('bank_account_number') }}" data-copied-label="Copied!" class="shrink-0 bg-brand hover:bg-brand-dark text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full transition-colors">Copy</button>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 my-5">
                            <span class="flex-1 h-px bg-cream-dark"></span>
                            <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-ink-soft">then pledge your gift</span>
                            <span class="flex-1 h-px bg-cream-dark"></span>
                        </div>

                        {{-- Pledge form --}}
                        <form action="{{ route('pledge.store') }}" method="POST" data-pledge-form novalidate-ajax>
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-ink mb-1.5">Your Name *</label>
                                    <input type="text" name="name" required class="w-full bg-white border-2 border-transparent focus:border-brand rounded-xl px-4 py-2.5 text-sm outline-none transition-colors" placeholder="Full name">
                                    <p class="hidden text-brand text-xs mt-1 font-medium" data-error-for="name"></p>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-ink mb-1.5">Email *</label>
                                    <input type="email" name="email" required class="w-full bg-white border-2 border-transparent focus:border-brand rounded-xl px-4 py-2.5 text-sm outline-none transition-colors" placeholder="you@email.com">
                                    <p class="hidden text-brand text-xs mt-1 font-medium" data-error-for="email"></p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-ink mb-1.5">Phone</label>
                                    <input type="text" name="phone" class="w-full bg-white border-2 border-transparent focus:border-brand rounded-xl px-4 py-2.5 text-sm outline-none transition-colors" placeholder="Optional">
                                    <p class="hidden text-brand text-xs mt-1 font-medium" data-error-for="phone"></p>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase tracking-wider text-ink mb-1.5">Amount ({{ $site->get('bank_currency', 'NGN') }})</label>
                                    <input type="number" name="amount" min="0" step="any" class="w-full bg-white border-2 border-transparent focus:border-brand rounded-xl px-4 py-2.5 text-sm outline-none transition-colors" placeholder="e.g. 10000">
                                    <p class="hidden text-brand text-xs mt-1 font-medium" data-error-for="amount"></p>
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-ink mb-1.5">I want to support</label>
                                <select name="category" class="w-full bg-white border-2 border-transparent focus:border-brand rounded-xl px-4 py-2.5 text-sm outline-none transition-colors">
                                    @foreach(['General Foundation Support', 'Support Healthcare', 'Support Education', 'Feed a Family', 'Humanitarian Relief'] as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach([2500, 5000, 15000, 50000] as $chip)
                                    <button type="button" data-amount-chip="{{ $chip }}" class="bg-white hover:bg-brand-soft border border-cream-dark text-ink text-xs font-bold px-3.5 py-1.5 rounded-full transition-colors">₦{{ number_format($chip) }}</button>
                                @endforeach
                            </div>

                            <div class="mt-4">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-ink mb-1.5">Message</label>
                                <textarea name="message" rows="2" class="w-full bg-white border-2 border-transparent focus:border-brand rounded-xl px-4 py-2.5 text-sm outline-none transition-colors resize-none" placeholder="Optional note with your gift"></textarea>
                            </div>

                            <p class="hidden text-brand text-xs mt-3 font-semibold" data-error-for="general"></p>

                            <button type="submit" data-pledge-submit class="btn-sweep mt-5 w-full inline-flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-bold uppercase tracking-wider px-8 py-4 rounded-full transition-all shadow-warm">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                <span data-submit-label>Pledge My Gift</span>
                            </button>
                            <p class="text-center text-[11px] text-ink-soft mt-3">We notify you when your transfer is confirmed.</p>
                        </form>
                    </div>

                    {{-- ─── Success view ─── --}}
                    <div class="hidden text-center py-8" data-modal-success-view>
                        <div class="w-20 h-20 mx-auto rounded-full bg-brand-soft flex items-center justify-center animate-heartbeat">
                            <svg class="w-10 h-10 text-brand" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </div>
                        <h4 class="text-2xl font-extrabold text-ink mt-5">Thank You<span data-success-name></span>!</h4>
                        <p class="text-sm text-ink-soft mt-2 max-w-xs mx-auto leading-relaxed">Your pledge has been received. Please complete your transfer with the bank details above — every naira reaches the field.</p>
                        <button data-donate-close class="mt-6 bg-ink hover:bg-brand text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
