<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-[#f6f1ec] text-ink antialiased">

@php
    $navItems = [
        ['admin.dashboard', 'Dashboard', 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10', null],
        ['admin.slides.index', 'Hero Slides', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', null],
        ['admin.causes.index', 'Campaigns', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', null],
        ['admin.events.index', 'Events', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', null],
        ['admin.team.index', 'Leadership Team', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', null],
        ['admin.gallery.index', 'Gallery', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', null],
        ['admin.pledges.index', 'Pledges', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', \App\Models\DonationPledge::where('status', 'new')->count()],
        ['admin.messages.index', 'Messages', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', \App\Models\ContactMessage::whereNull('read_at')->count()],
        ['admin.subscribers.index', 'Subscribers', 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm0 0v6', null],
        ['admin.settings.edit', 'Settings', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z', null],
        ['admin.profile.edit', 'Profile', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', null],
    ];
@endphp

<div class="min-h-screen lg:flex">

    {{-- Sidebar --}}
    <aside class="fixed lg:sticky top-0 lg:h-screen z-40 w-64 bg-ink text-white flex-col hidden lg:flex">
        <div class="p-5 border-b border-white/10">
            <div class="bg-white rounded-xl p-2.5 inline-block">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-auto">
            </div>
            <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.2em] text-white/50">Admin Panel</p>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            @foreach($navItems as [$routeName, $label, $path, $badge])
                @php $active = request()->routeIs(str_replace('.index', '.*', $routeName)) || request()->routeIs($routeName); @endphp
                <a href="{{ route($routeName) }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors {{ $active ? 'bg-brand text-white' : 'text-white/60 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                    <span class="flex-1">{{ $label }}</span>
                    @if($badge)
                        <span class="bg-gold text-ink text-[10px] font-extrabold px-2 py-0.5 rounded-full">{{ $badge }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/10">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 text-white/60 hover:text-white text-sm font-semibold px-4 py-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View Website
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 text-white/60 hover:text-brand-light text-sm font-semibold px-4 py-2 transition-colors text-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main column --}}
    <div class="flex-1 min-w-0 flex flex-col">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-cream-dark">
            <div class="flex items-center justify-between px-4 sm:px-8 h-16">
                <div class="flex items-center gap-3">
                    <span class="lg:hidden font-extrabold text-brand">MOUDE Admin</span>
                    <h1 class="hidden lg:block text-lg font-extrabold text-ink">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:block text-sm text-ink-soft">{{ auth()->user()->email }}</span>
                    <div class="w-9 h-9 rounded-full bg-brand text-white flex items-center justify-center text-sm font-extrabold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
            {{-- Mobile nav --}}
            <div class="lg:hidden overflow-x-auto px-3 pb-2 flex gap-1.5">
                @foreach($navItems as [$routeName, $label, $path, $badge])
                    <a href="{{ route($routeName) }}" class="shrink-0 text-[11px] font-bold px-3 py-1.5 rounded-full {{ request()->routeIs(str_replace('.index', '.*', $routeName)) ? 'bg-brand text-white' : 'bg-cream text-ink' }}">{{ $label }}</a>
                @endforeach
            </div>
        </header>

        {{-- Flash --}}
        @if(session('success') || session('error'))
            <div class="px-4 sm:px-8 pt-5" data-toast>
                <div class="flex items-start gap-3 {{ session('success') ? 'bg-green-600' : 'bg-brand' }} text-white rounded-2xl shadow-lg p-4 pr-12 relative max-w-2xl">
                    <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm font-medium">{{ session('success') ?? session('error') }}</p>
                    <button onclick="this.closest('[data-toast]').remove()" class="absolute top-3 right-3 text-white/70 hover:text-white" aria-label="Dismiss">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        @endif

        <main class="flex-1 p-4 sm:p-8">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
