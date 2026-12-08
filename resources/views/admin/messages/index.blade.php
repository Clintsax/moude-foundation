@extends('layouts.admin')

@section('title', 'Messages')

@section('content')

<div class="bg-white rounded-3xl shadow-sm overflow-hidden">
    <div class="divide-y divide-cream">
        @forelse($messages as $message)
            <a href="{{ route('admin.messages.show', $message) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-cream/60 transition-colors">
                <div class="w-11 h-11 rounded-full {{ $message->isRead() ? 'bg-cream text-ink-soft' : 'bg-gold-soft text-gold' }} flex items-center justify-center font-extrabold shrink-0">{{ strtoupper(substr($message->name, 0, 1)) }}</div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="font-bold text-sm text-ink">{{ $message->name }}</p>
                        @unless($message->isRead())
                            <span class="bg-gold text-ink text-[9px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full">New</span>
                        @endunless
                    </div>
                    <p class="text-xs text-ink-soft truncate mt-0.5"><span class="font-semibold">{{ $message->subject ? $message->subject . ' — ' : '' }}</span>{{ \Illuminate\Support\Str::limit($message->message, 80) }}</p>
                </div>
                <div class="text-right shrink-0 hidden sm:block">
                    <p class="text-xs text-ink-soft">{{ $message->email }}</p>
                    <p class="text-[10px] text-ink/40 mt-0.5">{{ $message->created_at->diffForHumans(short: true) }}</p>
                </div>
            </a>
        @empty
            <p class="px-6 py-10 text-center text-ink-soft">No messages yet — contact form submissions appear here.</p>
        @endforelse
    </div>
    @if($messages->hasPages())
        <div class="px-6 py-4 border-t border-cream">{{ $messages->links() }}</div>
    @endif
</div>

@endsection
