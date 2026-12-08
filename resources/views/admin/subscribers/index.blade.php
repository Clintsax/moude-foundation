@extends('layouts.admin')

@section('title', 'Subscribers')

@section('content')

<p class="text-sm text-ink-soft mb-6">Newsletter subscribers collected from the footer signup form.</p>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden max-w-2xl">
    <div class="divide-y divide-cream">
        @forelse($subscribers as $subscriber)
            <div class="flex items-center gap-4 px-6 py-4">
                <div class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm text-ink truncate">{{ $subscriber->email }}</p>
                    <p class="text-xs text-ink-soft">Joined {{ $subscriber->created_at->format('M j, Y') }}</p>
                </div>
                <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST" onsubmit="return confirm('Remove this subscriber?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-brand text-xs font-bold uppercase tracking-wider px-3 py-2 hover:underline">Remove</button>
                </form>
            </div>
        @empty
            <p class="px-6 py-10 text-center text-ink-soft">No subscribers yet — they appear here when visitors sign up in the footer.</p>
        @endforelse
    </div>
    @if($subscribers->hasPages())
        <div class="px-6 py-4 border-t border-cream">{{ $subscribers->links() }}</div>
    @endif
</div>

@endsection
