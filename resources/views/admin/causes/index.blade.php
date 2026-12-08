@extends('layouts.admin')

@section('title', 'Causes')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink-soft">Causes appear on the homepage, causes page, and donate flow.</p>
    <a href="{{ route('admin.causes.create') }}" class="inline-flex items-center gap-2 bg-brand text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-dark transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        New Cause
    </a>
</div>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[720px]">
            <thead>
                <tr class="border-b border-cream-dark text-left">
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Cause</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Category</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Progress</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Featured</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Status</th>
                    <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream">
                @forelse($causes as $cause)
                    <tr class="hover:bg-cream/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $cause->imageUrl() }}" alt="" class="w-12 h-12 rounded-xl object-cover shrink-0">
                                <div>
                                    <p class="font-bold text-ink">{{ $cause->title }}</p>
                                    <p class="text-xs text-ink-soft">₦{{ number_format((float) $cause->raised_amount) }} of ₦{{ number_format((float) $cause->goal_amount) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4"><span class="bg-brand-soft text-brand text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full">{{ $cause->category }}</span></td>
                        <td class="px-6 py-4">
                            <div class="w-24">
                                <div class="text-xs font-bold text-ink mb-1">{{ $cause->percent() }}%</div>
                                <div class="h-1.5 bg-cream-dark rounded-full overflow-hidden"><div class="h-full bg-brand rounded-full" style="width: {{ $cause->percent() }}%"></div></div>
                            </div>
                        </td>
                        <td class="px-6 py-4">{!! $cause->featured ? '<span class="text-gold font-bold">★ Yes</span>' : '<span class="text-ink/30">—</span>' !!}</td>
                        <td class="px-6 py-4"><span class="{{ $cause->active ? 'text-green-600' : 'text-ink/40' }} text-xs font-bold uppercase tracking-wider">{{ $cause->active ? 'Live' : 'Hidden' }}</span></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('causes.show', $cause->slug) }}" target="_blank" class="text-ink/40 hover:text-ink text-xs font-bold uppercase tracking-wider px-2 py-1.5" title="View on site">View</a>
                                <a href="{{ route('admin.causes.edit', $cause) }}" class="bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full transition-colors">Edit</a>
                                <form action="{{ route('admin.causes.destroy', $cause) }}" method="POST" onsubmit="return confirm('Delete this cause?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-brand-soft hover:bg-brand hover:text-white text-brand text-xs font-bold uppercase tracking-wider px-3 py-2 rounded-full transition-colors">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-10 text-center text-ink-soft">No causes yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
