@extends('layouts.admin')

@section('title', 'Donation Pledges')

@section('content')

<div class="flex flex-wrap items-center gap-2 mb-6">
    <a href="{{ route('admin.pledges.index') }}" class="text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full {{ !request('status') ? 'bg-brand text-white' : 'bg-white text-ink hover:bg-brand-soft' }} transition-colors">All</a>
    @foreach($statuses as $key => $label)
        <a href="{{ route('admin.pledges.index', ['status' => $key]) }}" class="text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full {{ request('status') === $key ? 'bg-brand text-white' : 'bg-white text-ink hover:bg-brand-soft' }} transition-colors">{{ $label }}</a>
    @endforeach
</div>

<div class="bg-white rounded-3xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[720px]">
            <thead>
                <tr class="border-b border-cream-dark text-left">
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Donor</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Amount</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Status</th>
                    <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Date</th>
                    <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-[0.15em] text-ink-soft">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream">
                @forelse($pledges as $pledge)
                    <tr class="hover:bg-cream/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-bold text-ink">{{ $pledge->name }}</p>
                            <p class="text-xs text-ink-soft">{{ $pledge->email }}</p>
                            @if($pledge->category)
                                <span class="mt-1 inline-block bg-brand-soft text-brand text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full">{{ $pledge->category }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-extrabold text-brand">{{ $pledge->amount ? '₦' . number_format((float) $pledge->amount) : '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full {{ $pledge->status === 'new' ? 'bg-gold-soft text-gold' : ($pledge->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-cream text-ink-soft') }}">{{ $statuses[$pledge->status] ?? $pledge->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-ink-soft text-xs">{{ $pledge->created_at->format('M j, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.pledges.show', $pledge) }}" class="bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold uppercase tracking-wider px-4 py-2 rounded-full transition-colors">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-ink-soft">No pledges yet — they appear here when donors submit the pledge form.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pledges->hasPages())
        <div class="px-6 py-4 border-t border-cream">{{ $pledges->links() }}</div>
    @endif
</div>

@endsection
