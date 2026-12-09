@extends('layouts.admin')

@section('title', 'Pledge Detail')

@section('content')

<div class="max-w-2xl">
    <a href="{{ route('admin.pledges.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-ink mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to pledges
    </a>

    <div class="bg-white rounded-3xl shadow-sm p-6 sm:p-8">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-brand-soft text-brand flex items-center justify-center font-extrabold text-xl">{{ strtoupper(substr($pledge->name, 0, 1)) }}</div>
                <div>
                    <h2 class="text-xl font-extrabold text-ink">{{ $pledge->name }}</h2>
                    <p class="text-sm text-ink-soft">{{ $pledge->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
            </div>
            @if($pledge->amount)
                <div class="text-right">
                    <div class="text-2xl font-extrabold text-brand">₦{{ number_format((float) $pledge->amount) }}</div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">pledged</div>
                </div>
            @endif
        </div>

        <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Email</div>
                <a href="mailto:{{ $pledge->email }}" class="text-sm font-semibold text-brand hover:underline break-all">{{ $pledge->email }}</a>
            </div>
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Phone</div>
                <p class="text-sm font-semibold text-ink">{{ $pledge->phone ?: '—' }}</p>
            </div>
            <div class="bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft">Category</div>
                <p class="text-sm font-semibold text-ink">{{ $pledge->category ?: 'General Foundation Support' }}</p>
            </div>
        </div>

        @if($pledge->message)
            <div class="mt-4 bg-cream rounded-2xl p-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-ink-soft mb-1.5">Message</div>
                <p class="text-sm text-ink leading-relaxed whitespace-pre-wrap">{{ $pledge->message }}</p>
            </div>
        @endif

        <div class="mt-7 flex flex-wrap items-center gap-3">
            @foreach(\App\Models\DonationPledge::STATUSES as $key => $label)
                <form action="{{ route('admin.pledges.status', $pledge) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="{{ $key }}">
                    <button type="submit" class="text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors {{ $pledge->status === $key ? 'bg-brand text-white' : 'bg-cream text-ink hover:bg-brand-soft' }}">
                        {{ $label }}
                    </button>
                </form>
            @endforeach

            <form action="{{ route('admin.pledges.destroy', $pledge) }}" method="POST" onsubmit="return confirm('Delete this pledge?')" class="ml-auto">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full bg-brand-soft text-brand hover:bg-brand hover:text-white transition-colors">Delete</button>
            </form>
        </div>
    </div>
</div>

@endsection
