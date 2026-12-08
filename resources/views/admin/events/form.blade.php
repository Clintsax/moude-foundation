@extends('layouts.admin')

@section('title', $event->exists ? 'Edit Event' : 'New Event')

@section('content')

@php $editing = $event->exists; @endphp

<form action="{{ $editing ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">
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
            <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. December Feeding & Welfare Outreach">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Date</label>
                <input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Location</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="e.g. Enugu, Nigeria">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Status *</label>
                <select name="status" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30">
                    <option value="upcoming" {{ old('status', $event->status) === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    <option value="past" {{ old('status', $event->status) === 'past' ? 'selected' : '' }}>Past</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Excerpt</label>
            <input type="text" name="excerpt" value="{{ old('excerpt', $event->excerpt) }}" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="One-line summary shown on cards">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Full Description</label>
            <textarea name="description" rows="6" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-brand/30" placeholder="Separate paragraphs with blank lines…">{{ old('description', $event->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Image</label>
            @if($editing && $event->image)
                <img src="{{ $event->imageUrl() }}" alt="" class="h-32 rounded-xl object-cover mb-3">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full bg-cream rounded-xl px-4 py-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-brand file:text-white file:text-xs file:font-bold file:px-4 file:py-2 hover:file:bg-brand-dark">
        </div>

        <label class="flex items-center gap-2.5 cursor-pointer">
            <input type="checkbox" name="active" value="1" {{ old('active', $event->active ?? true) ? 'checked' : '' }} class="rounded border-gray-300 text-brand focus:ring-brand w-5 h-5">
            <span class="text-sm font-semibold text-ink">Visible on site</span>
        </label>
    </div>

    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">{{ $editing ? 'Save Changes' : 'Create Event' }}</button>
        <a href="{{ route('admin.events.index') }}" class="text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-ink px-4 py-3.5">Cancel</a>
    </div>
</form>

@endsection
