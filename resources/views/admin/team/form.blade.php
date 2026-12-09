@extends('layouts.admin')

@section('title', $member->exists ? 'Edit Team Member' : 'Add Team Member')

@section('content')

<div class="max-w-3xl">
    <a href="{{ route('admin.team.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-brand transition-colors mb-5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        Back to Team
    </a>

    <form action="{{ $member->exists ? route('admin.team.update', $member) : route('admin.team.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-sm p-7 sm:p-9">
        @csrf
        @if($member->exists) @method('PUT') @endif

        <h2 class="text-xl font-extrabold text-ink mb-1">{{ $member->exists ? 'Edit Team Member' : 'Add Team Member' }}</h2>
        <p class="text-sm text-ink-soft mb-7">Only publish names, titles and photographs that have been officially approved by the foundation.</p>

        @if($errors->any())
            <div class="mb-6 bg-brand-soft border border-brand/20 rounded-2xl p-4">
                <ul class="text-sm text-brand font-medium space-y-1">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Full Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3 text-sm outline-none transition-colors">
            </div>
            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Title / Role *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $member->title) }}" required class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3 text-sm outline-none transition-colors" placeholder="e.g. Board Chairperson">
            </div>
            <div>
                <label for="order" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Display Order</label>
                <input type="number" id="order" name="order" value="{{ old('order', $member->order ?? 0) }}" min="0" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3 text-sm outline-none transition-colors">
            </div>
            <div>
                <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Photograph</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="w-full bg-cream rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand file:text-white hover:file:bg-brand-dark">
                @if($member->photo)
                    <img src="{{ $member->photoUrl() }}" alt="" class="mt-3 h-20 w-20 object-cover rounded-xl">
                @endif
            </div>
        </div>

        <div class="mt-5">
            <label for="bio" class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Biography</label>
            <textarea id="bio" name="bio" rows="5" class="w-full bg-cream border-2 border-transparent focus:border-brand rounded-xl px-4 py-3 text-sm outline-none transition-colors resize-none" placeholder="Short approved biography…">{{ old('bio', $member->bio) }}</textarea>
        </div>

        <label class="mt-5 flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="active" value="1" {{ old('active', $member->active ?? true) ? 'checked' : '' }} class="w-5 h-5 rounded border-cream-dark text-brand focus:ring-brand">
            <span class="text-sm font-semibold text-ink">Published — visible on the public Leadership page</span>
        </label>

        <div class="mt-8 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-8 py-3.5 rounded-full transition-colors">
                {{ $member->exists ? 'Save Changes' : 'Add Member' }}
            </button>
            <a href="{{ route('admin.team.index') }}" class="text-xs font-bold uppercase tracking-wider text-ink-soft hover:text-ink px-4 py-3.5 transition-colors">Cancel</a>
        </div>
    </form>
</div>

@endsection
