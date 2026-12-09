@extends('layouts.admin')

@section('title', 'Leadership Team')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink-soft">Manage confirmed leadership appointments — they appear on the public Leadership page. Only publish names and titles that have been officially approved.</p>
    <a href="{{ route('admin.team.create') }}" class="shrink-0 ml-4 inline-flex items-center gap-2 bg-brand text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-dark transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        Add Member
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($members as $member)
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <div class="relative h-44 bg-cream">
                <img src="{{ $member->photoUrl() }}" alt="" class="w-full h-full object-cover">
                <span class="absolute top-3 left-3 bg-ink/70 backdrop-blur text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">Order: {{ $member->order }}</span>
                <span class="absolute top-3 right-3 {{ $member->active ? 'bg-green-500' : 'bg-ink/60' }} text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">{{ $member->active ? 'Published' : 'Hidden' }}</span>
            </div>
            <div class="p-5">
                <h3 class="font-extrabold text-ink">{{ $member->name }}</h3>
                <p class="text-xs font-bold uppercase tracking-wider text-brand mt-0.5">{{ $member->title }}</p>
                @if($member->bio)
                    <p class="mt-2 text-xs text-ink-soft line-clamp-2">{{ $member->bio }}</p>
                @endif
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.team.edit', $member) }}" class="flex-1 text-center bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">Edit</a>
                    <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Remove this team member?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-brand-soft hover:bg-brand hover:text-white text-brand text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-3xl p-12 text-center text-ink-soft">
            <p class="font-bold text-ink mb-2">No team members published yet.</p>
            <p class="text-sm max-w-lg mx-auto">The public Leadership page currently shows the founder and the planned governance structure with "to be announced" placeholders. Add members here only after names, titles and photographs have been officially approved.</p>
            <a href="{{ route('admin.team.create') }}" class="mt-5 inline-block text-brand font-bold hover:underline text-sm">Add your first team member →</a>
        </div>
    @endforelse
</div>

@endsection
