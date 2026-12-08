@extends('layouts.admin')

@section('title', $cause->exists ? 'Edit Cause' : 'New Cause')

@section('content')

@php $editing = $cause->exists; @endphp

<form action="{{ $editing ? route('admin.causes.update', $cause) : route('admin.causes.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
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
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title', $cause->title) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Child Hunger Relief">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Excerpt</label>
            <input type="text" name="excerpt" value="{{ old('excerpt', $cause->excerpt) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="One-line summary shown on cards">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Full Description</label>
            <textarea name="description" rows="6" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="Separate paragraphs with blank lines…">{{ old('description', $cause->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Image</label>
            @if($editing && $cause->image)
                <img src="{{ $cause->imageUrl() }}" alt="" class="h-32 rounded-xl object-cover mb-3">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full bg-cream rounded-xl px-4 py-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-brand file:text-white file:text-xs file:font-bold file:px-4 file:py-2 hover:file:bg-brand-dark">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Goal Amount (₦)</label>
                <input type="number" name="goal_amount" value="{{ old('goal_amount', $cause->goal_amount ?: '') }}" min="0" step="any" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="5000000">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Raised So Far (₦)</label>
                <input type="number" name="raised_amount" value="{{ old('raised_amount', $cause->raised_amount ?: '') }}" min="0" step="any" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="1250000">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Category</label>
                <select name="category" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                    @foreach(['feeding' => 'Feeding Program', 'education' => 'Education Support', 'outreach' => 'Community Outreach', 'general' => 'General'] as $val => $label)
                        <option value="{{ $val }}" {{ old('category', $cause->category) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 items-end">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $cause->sort_order ?? 0) }}" min="0" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
            </div>
            <label class="flex items-center gap-2.5 pb-3 cursor-pointer">
                <input type="checkbox" name="featured" value="1" {{ old('featured', $cause->featured) ? 'checked' : '' }} class="rounded border-gray-300 text-brand focus:ring-brand w-5 h-5">
                <span class="text-sm font-semibold text-ink">Featured on homepage</span>
            </label>
            <label class="flex items-center gap-2.5 pb-3 cursor-pointer">
                <input type="checkbox" name="active" value="1" {{ old('active', $cause->active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand focus:ring-brand w-5 h-5">
                <span class="text-sm font-semibold text-ink">Visible on site</span>
            </label>
        </div>
    </div>

    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">{{ $editing ? 'Save Changes' : 'Create Cause' }}</button>
        <a href="{{ route('admin.causes.index') }}" class="text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-ink px-4 py-3.5">Cancel</a>
    </div>
</form>

@endsection
