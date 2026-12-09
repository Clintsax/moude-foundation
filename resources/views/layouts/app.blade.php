<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $site->get('site_name', 'Michael Onuigweude Foundation'))</title>
    <meta name="description" content="@yield('meta_description', 'Michael Onuigweude Foundation Inc. — humanitarian support for families and children in need globally. We feed hungry children, support education, and care for widows and families. For the love of humanity… let love lead.')">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
</head>
<body class="font-sans text-ink bg-white antialiased overflow-x-hidden">

    {{-- ─── Top utility bar ─────────────────────────────────── --}}
    <div class="bg-ink text-white/80 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between h-9">
            <div class="flex items-center gap-5">
                <a href="mailto:{{ $site->get('contact_email') }}" class="hidden sm:flex items-center gap-1.5 hover:text-gold transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    {{ $site->get('contact_email') }}
                </a>
                <a href="tel:{{ preg_replace('/\s+/', '', $site->get('contact_phone')) }}" class="flex items-center gap-1.5 hover:text-gold transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    {{ $site->get('contact_phone') }}
                </a>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden md:inline text-gold font-semibold tracking-wide uppercase text-[10px]">For the love of humanity — let love lead</span>
                <div class="flex items-center gap-2.5 ml-3">
                    <a href="{{ $site->get('social_facebook', '#') }}" aria-label="Facebook" class="hover:text-gold transition-colors"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.5-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.45 2.89h-2.33v6.99A10 10 0 0022 12z"/></svg></a>
                    <a href="{{ $site->get('social_instagram', '#') }}" aria-label="Instagram" class="hover:text-gold transition-colors"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.64.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 7a5 5 0 100 10 5 5 0 000-10zm0 8.25a3.25 3.25 0 110-6.5 3.25 3.25 0 010 6.5zm5.2-9.65a1.17 1.17 0 100 2.34 1.17 1.17 0 000-2.34z"/></svg></a>
                    <a href="{{ $site->get('social_linkedin', '#') }}" aria-label="LinkedIn" class="hover:text-gold transition-colors"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.07 2.07 0 110-4.13 2.07 2.07 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45z"/></svg></a>
                    <a href="{{ $site->get('social_youtube', '#') }}" aria-label="YouTube" class="hover:text-gold transition-colors"><svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.19a3.02 3.02 0 00-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 00.5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 002.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 002.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/></svg></a>
                </div>
            </div>
        </div>
    </div>

    {{-- ─── Sticky header ───────────────────────────────────── --}}
    <header class="site-header sticky top-0 z-50 bg-white/95 backdrop-blur-md">
        <div class="header-inner max-w-7xl mx-auto px-4 sm:px-6 flex items-center justify-between py-4">
            <a href="{{ route('home') }}" class="flex items-center shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="{{ $site->get('site_name', 'Michael Onuigweude Foundation') }}" class="h-11 sm:h-13 w-auto">
            </a>

            <nav class="hidden lg:flex items-center gap-5 xl:gap-7 text-[12px] xl:text-[13px] font-semibold uppercase tracking-wider">
                @php $nav = [['home', 'Home'], ['about', 'About Us'], ['programs', 'Programs'], ['leadership', 'Leadership'], ['get-involved', 'Get Involved'], ['gallery', 'Gallery'], ['contact', 'Contact']]; @endphp
                @foreach($nav as [$routeName, $label])
                    <a href="{{ route($routeName) }}" class="relative py-1 transition-colors {{ request()->routeIs($routeName . '*') ? 'text-brand' : 'text-ink hover:text-brand' }}">
                        {{ $label }}
                        @if(request()->routeIs($routeName . '*'))
                            <span class="absolute -bottom-0.5 left-0 right-0 h-0.5 bg-brand rounded-full"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('donate') }}" class="btn-sweep hidden sm:inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-[13px] font-bold uppercase tracking-wider px-6 py-3 rounded-full transition-colors shadow-warm">
                    <svg class="w-4 h-4 animate-heartbeat" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    Donate
                </a>
                <button data-drawer-open class="lg:hidden p-2 text-ink" aria-label="Open menu">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- ─── Mobile drawer ───────────────────────────────────── --}}
    <div class="drawer-overlay fixed inset-0 bg-ink/50 backdrop-blur-sm z-[60] hidden"></div>
    <aside class="mobile-drawer fixed top-0 right-0 bottom-0 w-80 max-w-[85vw] bg-white z-[70] shadow-lift flex flex-col">
        <div class="flex items-center justify-between p-5 border-b border-cream-dark">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto">
            <button data-drawer-close class="p-2 text-ink" aria-label="Close menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="flex flex-col p-5 gap-1 text-sm font-semibold uppercase tracking-wider">
            @foreach([['home', 'Home'], ['about', 'About Us'], ['programs', 'Programs'], ['leadership', 'Leadership'], ['get-involved', 'Get Involved'], ['causes', 'Campaigns'], ['gallery', 'Gallery'], ['events', 'Events'], ['faq', 'FAQ'], ['contact', 'Contact']] as [$routeName, $label])
                <a href="{{ route($routeName) }}" class="px-4 py-3.5 rounded-xl transition-colors {{ request()->routeIs($routeName . '*') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-cream' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="mt-auto p-5">
            <a href="{{ route('donate') }}" class="btn-sweep flex items-center justify-center gap-2 bg-brand text-white text-sm font-bold uppercase tracking-wider px-6 py-4 rounded-full">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                Donate Now
            </a>
        </div>
    </aside>

    {{-- ─── Flash toast ─────────────────────────────────────── --}}
    @if(session('success') || session('error'))
        <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[80] w-full max-w-lg px-4" data-toast>
            <div class="flex items-start gap-3 {{ session('success') ? 'bg-green-600' : 'bg-brand' }} text-white rounded-2xl shadow-lift p-4 pr-12 relative">
                <svg class="w-6 h-6 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm font-medium leading-relaxed">{{ session('success') ?? session('error') }}</p>
                <button onclick="this.closest('[data-toast]').remove()" class="absolute top-3 right-3 text-white/70 hover:text-white" aria-label="Dismiss">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    {{-- ─── Page content ────────────────────────────────────── --}}
    <main>
        @yield('content')
    </main>

    {{-- ─── Footer ──────────────────────────────────────────── --}}
    <footer class="bg-ink text-white/70 relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-brand/10 blur-3xl pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-16 pb-8 relative">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8">
                <div>
                    <div class="inline-block bg-white rounded-2xl p-3 mb-5">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $site->get('site_name') }}" class="h-10 w-auto">
                    </div>
                    <p class="text-sm font-semibold text-white/90 leading-relaxed">{{ $site->get('site_tagline', 'Humanitarian Support for Families and Children in Need Globally') }}.</p>
                    <p class="text-sm leading-relaxed mt-3">Supporting vulnerable individuals, families and underserved communities through healthcare, education, basic necessities and humanitarian relief. For the love of humanity… let love lead.</p>
                    <div class="flex items-center gap-3 mt-5">
                        <a href="{{ $site->get('social_facebook', '#') }}" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.5-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.45 2.89h-2.33v6.99A10 10 0 0022 12z"/></svg></a>
                        <a href="{{ $site->get('social_instagram', '#') }}" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.64.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 7a5 5 0 100 10 5 5 0 000-10zm0 8.25a3.25 3.25 0 110-6.5 3.25 3.25 0 010 6.5zm5.2-9.65a1.17 1.17 0 100 2.34 1.17 1.17 0 000-2.34z"/></svg></a>
                        <a href="{{ $site->get('social_linkedin', '#') }}" aria-label="LinkedIn" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.07 2.07 0 110-4.13 2.07 2.07 0 010 4.13zM7.12 20.45H3.56V9h3.56v11.45z"/></svg></a>
                        <a href="{{ $site->get('social_youtube', '#') }}" aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand transition-colors"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.5 6.19a3.02 3.02 0 00-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 00.5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 002.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 002.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z"/></svg></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold uppercase tracking-wider text-sm mb-5">Quick Links</h4>
                    <ul class="space-y-3 text-sm">
                        @foreach([['home', 'Home'], ['about', 'About Us'], ['programs', 'Our Programs'], ['get-involved', 'Get Involved'], ['causes', 'Campaigns'], ['events', 'Events'], ['faq', 'FAQ'], ['contact', 'Contact Us'], ['donate', 'Donate'], ['privacy', 'Privacy Policy'], ['terms', 'Terms & Conditions']] as [$routeName, $label])
                            <li><a href="{{ route($routeName) }}" class="hover:text-gold transition-colors inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand inline-block"></span>{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold uppercase tracking-wider text-sm mb-5">Our Programs</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ route('causes') }}" class="hover:text-gold transition-colors inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand inline-block"></span>Child Feeding &amp; Nutrition</a></li>
                        <li><a href="{{ route('causes') }}" class="hover:text-gold transition-colors inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand inline-block"></span>Education &amp; School Support</a></li>
                        <li><a href="{{ route('causes') }}" class="hover:text-gold transition-colors inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand inline-block"></span>Widows &amp; Family Welfare</a></li>
                        <li><a href="{{ route('causes') }}" class="hover:text-gold transition-colors inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-brand inline-block"></span>Community Outreach</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold uppercase tracking-wider text-sm mb-5">Stay in the Loop</h4>
                    <p class="text-sm mb-4">Get updates on outreaches, impact stories, and how your kindness is changing lives.</p>
                    <form action="{{ route('subscribe.store') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="email" name="email" required placeholder="Your email address" class="flex-1 min-w-0 bg-white/10 border border-white/10 rounded-full px-4 py-2.5 text-sm text-white placeholder:text-white/40 focus:outline-none focus:border-brand">
                        <button type="submit" class="shrink-0 bg-brand hover:bg-brand-dark text-white rounded-full w-11 h-11 flex items-center justify-center transition-colors" aria-label="Subscribe">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                    <div class="mt-5 space-y-2 text-sm">
                        <p class="flex items-center gap-2"><svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>{{ $site->get('contact_email') }}</p>
                        <p class="flex items-center gap-2"><svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>{{ $site->get('contact_address') }}</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/50">
                <p>&copy; {{ date('Y') }} {{ $site->get('site_name', 'Michael Onuigweude Foundation') }}. All rights reserved.</p>
                <p>For the love of humanity — <span class="text-gold font-semibold">let love lead</span>.</p>
            </div>
        </div>
    </footer>

    {{-- ─── Floating donate pill ────────────────────────────── --}}
    @unless(request()->routeIs('donate'))
        <a href="{{ route('donate') }}" class="btn-sweep fixed bottom-6 right-6 z-40 inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider pl-4 pr-5 py-3.5 rounded-full shadow-lift transition-all hover:scale-105">
            <svg class="w-4 h-4 animate-heartbeat" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            Donate
        </a>
    @endunless

    {{-- ─── Donation modal ──────────────────────────────────── --}}
    @include('partials.donate-modal')

</body>
</html>
