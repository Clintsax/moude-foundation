@extends('layouts.admin')

@section('title', 'Hero Slides')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-ink-soft">Manage the homepage hero slider — images, headlines, and buttons.</p>
    <a href="{{ route('admin.slides.create') }}" class="inline-flex items-center gap-2 bg-brand text-white text-xs font-bold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-brand-dark transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
        New Slide
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($slides as $slide)
        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <div class="relative h-44">
                <img src="{{ $slide->imageUrl() }}" alt="" class="w-full h-full object-cover">
                <span class="absolute top-3 left-3 bg-ink/70 backdrop-blur text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">Order: {{ $slide->sort_order }}</span>
                <span class="absolute top-3 right-3 {{ $slide->active ? 'bg-green-500' : 'bg-ink/60' }} text-white text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full">{{ $slide->active ? 'Active' : 'Hidden' }}</span>
            </div>
            <div class="p-5">
                <h3 class="font-extrabold text-ink">{{ $slide->heading }} <span class="text-brand">{{ $slide->heading_accent }}</span></h3>
                <p class="mt-1 text-xs text-ink-soft line-clamp-2">{{ $slide->subtext }}</p>
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.slides.edit', $slide) }}" class="flex-1 text-center bg-cream hover:bg-brand hover:text-white text-ink text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">Edit</a>
                    <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-brand-soft hover:bg-brand hover:text-white text-brand text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-full transition-colors">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-3xl p-12 text-center text-ink-soft">
            <p>No slides yet. <a href="{{ route('admin.slides.create') }}" class="text-brand font-bold hover:underline">Create your first slide</a> — it appears in the homepage hero.</p>
        </div>
    @endforelse
</div>

@endsection
