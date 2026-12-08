@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
    @foreach([
        ['Donation Pledges', $pledgeCount, '₦' . number_format((float) $pledgeTotal) . ' pledged', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'admin.pledges.index', 'bg-brand'],
        ['Unread Messages', $unreadMessages, 'in your inbox', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'admin.messages.index', 'bg-gold'],
        ['Subscribers', $subscriberCount, 'newsletter family', 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm0 0v6', 'admin.subscribers.index', 'bg-ink'],
        ['Gallery Photos', $photoCount, 'moments captured', 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'admin.gallery.index', 'bg-brand-dark'],
    ] as [$label, $value, $sub, $path, $dest, $color])
        <a href="{{ route($dest) }}" class="group bg-white rounded-3xl p-6 shadow-sm hover:shadow-lift hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between">
                <div class="w-12 h-12 rounded-2xl {{ $color }} text-white flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                </div>
                <svg class="w-5 h-5 text-ink/20 group-hover:text-brand group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </div>
            <div class="mt-4 text-3xl font-extrabold text-ink">{{ $value }}</div>
            <div class="text-xs font-bold uppercase tracking-wider text-ink-soft mt-1">{{ $label }}</div>
            <div class="text-xs text-ink/40 mt-0.5">{{ $sub }}</div>
        </a>
    @endforeach
</div>

{{-- Quick actions --}}
<div class="mt-6 flex flex-wrap gap-3">
    <a href="{{ route('admin.causes.create') }}" class="inline-flex items-center gap-2 bg-brand text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-dark transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        New Cause
    </a>
    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 bg-ink text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        New Event
    </a>
    <a href="{{ route('admin.slides.create') }}" class="inline-flex items-center gap-2 bg-white text-ink text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-soft transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        New Hero Slide
    </a>
    <a href="{{ route('admin.settings.edit', ['tab' => 'smtp']) }}" class="inline-flex items-center gap-2 bg-white text-ink text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-soft transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Configure SMTP
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
    {{-- Recent pledges --}}
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-cream-dark">
            <h2 class="font-extrabold text-ink">Recent Pledges</h2>
            <a href="{{ route('admin.pledges.index') }}" class="text-xs font-bold text-brand uppercase tracking-wider hover:underline">View all</a>
        </div>
        <div class="divide-y divide-cream">
            @forelse($recentPledges as $pledge)
                <a href="{{ route('admin.pledges.show', $pledge) }}" class="flex items-center gap-4 px-6 py-3.5 hover:bg-cream/60 transition-colors">
                    <div class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center font-extrabold text-sm shrink-0">{{ strtoupper(substr($pledge->name, 0, 1)) }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm text-ink truncate">{{ $pledge->name }}</p>
                        <p class="text-xs text-ink-soft truncate">{{ $pledge->email }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-extrabold text-sm text-brand">{{ $pledge->amount ? '₦' . number_format((float) $pledge->amount) : '—' }}</p>
                        <p class="text-[10px] uppercase font-bold tracking-wider {{ $pledge->status === 'new' ? 'text-gold' : ($pledge->status === 'confirmed' ? 'text-green-600' : 'text-ink-soft') }}">{{ $pledge->status }}</p>
                    </div>
                </a>
            @empty
                <p class="px-6 py-8 text-sm text-ink-soft text-center">No pledges yet — they'll appear here when donors submit the pledge form.</p>
            @endforelse
        </div>
    </div>

    {{-- Recent messages --}}
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-cream-dark">
            <h2 class="font-extrabold text-ink">Recent Messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-brand uppercase tracking-wider hover:underline">View all</a>
        </div>
        <div class="divide-y divide-cream">
            @forelse($recentMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-4 px-6 py-3.5 hover:bg-cream/60 transition-colors">
                    <div class="w-10 h-10 rounded-full {{ $message->isRead() ? 'bg-cream text-ink-soft' : 'bg-gold-soft text-gold' }} flex items-center justify-center font-extrabold text-sm shrink-0">{{ strtoupper(substr($message->name, 0, 1)) }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm text-ink truncate">{{ $message->name }} @unless($message->isRead())<span class="ml-1 inline-block w-2 h-2 rounded-full bg-gold align-middle"></span>@endunless</p>
                        <p class="text-xs text-ink-soft truncate">{{ $message->subject ?: Str::limit($message->message, 40) }}</p>
                    </div>
                    <span class="text-[10px] text-ink/40 shrink-0">{{ $message->created_at->diffForHumans(short: true) }}</span>
                </a>
            @empty
                <p class="px-6 py-8 text-sm text-ink-soft text-center">No messages yet — contact form submissions will appear here.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
