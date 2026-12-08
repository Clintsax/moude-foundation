@extends('layouts.admin')

@section('title', 'Events')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink-soft">Outreach events — upcoming ones are highlighted on the events page.</p>
    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 bg-brand text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-dark transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        New Event
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($events as $event)
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <div class="relative h-44">
                <img src="{{ $event->imageUrl() }}" alt="" class="w-full h-full object-cover">
                <span class="absolute top-3 right-3 {{ $event->status === 'upcoming' ? 'bg-gold text-ink' : 'bg-ink/60 text-white' }} text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">{{ $event->status }}</span>
                @if($event->event_date)
                    <span class="absolute top-3 left-3 bg-white text-ink text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">{{ $event->event_date->format('M j, Y') }}</span>
                @endif
            </div>
            <div class="p-5">
                <h3 class="font-extrabold text-ink">{{ $event->title }}</h3>
                <p class="mt-1 text-xs text-ink-soft line-clamp-2">{{ $event->excerpt }}</p>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.events.edit', $event) }}" class="flex-1 text-center bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">Edit</a>
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete this event?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-brand-soft hover:bg-brand hover:text-white text-brand text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-3xl p-12 text-center text-ink-soft">No events yet.</div>
    @endforelse
</div>

@endsection
