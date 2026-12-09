@extends('layouts.admin')

@section('title', 'Message Detail')

@section('content')

<div class="max-w-2xl">
    <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-ink mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to messages
    </a>

    <div class="bg-white rounded-3xl shadow-sm p-6 sm:p-8">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-gold-soft text-gold flex items-center justify-center font-extrabold text-xl">{{ strtoupper(substr($message->name, 0, 1)) }}</div>
            <div>
                <h2 class="text-xl font-extrabold text-ink">{{ $message->name }}</h2>
                <p class="text-sm text-ink-soft">{{ $message->created_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Email</div>
                <a href="mailto:{{ $message->email }}" class="text-sm font-semibold text-brand hover:underline break-all">{{ $message->email }}</a>
            </div>
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Subject</div>
                <p class="text-sm font-semibold text-ink">{{ $message->subject ?: '—' }}</p>
            </div>
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Phone</div>
                <p class="text-sm font-semibold text-ink">{{ $message->phone ?: '—' }}</p>
            </div>
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Country</div>
                <p class="text-sm font-semibold text-ink">{{ $message->country ?: '—' }}</p>
            </div>
        </div>

        <div class="mt-4 bg-cream rounded-2xl p-5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft mb-2">Message</div>
            <p class="text-sm text-ink leading-relaxed whitespace-pre-wrap">{{ $message->message }}</p>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject ?: 'Your message to us' }}" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-full transition-colors">Reply by Email</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')" class="ml-auto">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full bg-brand-soft text-brand hover:bg-brand hover:text-white transition-colors">Delete</button>
            </form>
        </div>
    </div>
</div>

@endsection
