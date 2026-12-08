@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit Slide' : 'New Slide')

@section('content')

@php $editing = $slide->exists; @endphp

<form action="{{ $editing ? route('admin.slides.update', $slide) : route('admin.slides.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
    @csrf
    @if($editing) @method('PUT') @endif

    @if($errors->any())
        <div class="mb-5 bg-brand-soft border border-brand/20 rounded-2xl p-4">
            <ul class="text-sm text-brand font-medium space-y-1">
                @foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm p-6 sm:p-8 space-y-5">
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Slide Image {{ $editing ? '' : '*' }}</label>
            @if($editing && $slide->image)
                <img src="{{ $slide->imageUrl() }}" alt="" class="h-32 rounded-xl object-cover mb-3">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full bg-cream rounded-xl px-4 py-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-brand file:text-white file:text-xs file:font-bold file:px-4 file:py-2 hover:file:bg-brand-dark">
            <p class="mt-1.5 text-xs text-ink/50">Wide landscape photos work best (the hero is full-width). Max 4MB.</p>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Eyebrow Text</label>
            <input type="text" name="eyebrow" value="{{ old('eyebrow', $slide->eyebrow) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Feeding Program">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Heading Line 1 *</label>
                <input type="text" name="heading" value="{{ old('heading', $slide->heading) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. No Child Should Ever">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Heading Line 2 (accent color)</label>
                <input type="text" name="heading_accent" value="{{ old('heading_accent', $slide->heading_accent) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Go to Bed Hungry">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Subtext</label>
            <textarea name="subtext" rows="3" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30 resize-none" placeholder="One or two sentences under the headline…">{{ old('subtext', $slide->subtext) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Primary Button Label</label>
                <input type="text" name="primary_label" value="{{ old('primary_label', $slide->primary_label) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Donate Now">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Primary Button URL</label>
                <input type="text" name="primary_url" value="{{ old('primary_url', $slide->primary_url) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="/donate">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Secondary Button Label</label>
                <input type="text" name="secondary_label" value="{{ old('secondary_label', $slide->secondary_label) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. View Gallery">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Secondary Button URL</label>
                <input type="text" name="secondary_url" value="{{ old('secondary_url', $slide->secondary_url) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="/gallery">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-end">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" min="0" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                <p class="mt-1.5 text-xs text-ink/50">Lower numbers appear first.</p>
            </div>
            <label class="flex items-center gap-2.5 pb-3 cursor-pointer">
                <input type="checkbox" name="active" value="1" {{ old('active', $slide->active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand focus:ring-brand w-5 h-5">
                <span class="text-sm font-semibold text-ink">Slide is visible</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">{{ $editing ? 'Save Changes' : 'Create Slide' }}</button>
        <a href="{{ route('admin.slides.index') }}" class="text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-ink px-4 py-3.5">Cancel</a>
    </div>
</form>

@endsection
