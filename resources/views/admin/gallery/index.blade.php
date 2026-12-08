@extends('layouts.admin')

@section('title', 'Gallery')

@section('content')

{{-- Upload form --}}
<div class="bg-white rounded-3xl shadow-sm p-6 sm:p-8 mb-8">
    <h2 class="font-extrabold text-ink text-lg">Add Photos</h2>
    <p class="text-sm text-ink-soft mt-1">Upload one or more photos — they appear in the public gallery with the category you choose.</p>

    @if($errors->any())
        <div class="mt-4 bg-brand-soft border border-brand/20 rounded-2xl p-4">
            <ul class="text-sm text-brand font-medium space-y-1">
                @foreach($errors->all() as $error)<li>• {{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 grid sm:grid-cols-[1fr_auto_auto_auto] gap-4 items-end">
        @csrf
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Photos *</label>
            <input type="file" name="images[]" accept="image/*" multiple required class="w-full bg-cream rounded-xl px-4 py-3 text-sm file:mr-4 file:rounded-full file:border-0 file:bg-brand file:text-white file:text-xs file:font-bold file:px-4 file:py-2 hover:file:bg-brand-dark">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Category *</label>
            <select name="category" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none">
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Caption</label>
            <input type="text" name="caption" class="w-full bg-cream rounded-xl px-4 py-3 text-sm outline-none" placeholder="Optional">
        </div>
        <button type="submit" class="bg-brand hover:bg-brand-dark text-white text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-full transition-colors">Upload</button>
    </form>
</div>

{{-- Photo grid --}}
<h2 class="font-extrabold text-ink text-lg mb-4">All Photos ({{ $photos->count() }})</h2>
<div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-5 gap-4">
    @foreach($photos as $photo)
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden group">
            <div class="relative aspect-[3/4]">
                <img src="{{ $photo->imageUrl() }}" alt="" loading="lazy" class="w-full h-full object-cover">
                @unless($photo->active)
                    <span class="absolute top-2 right-2 bg-ink/70 text-white text-[9px] font-bold uppercase tracking-wider px-2 py-1 rounded-full">Hidden</span>
                @endunless
            </div>
            <div class="p-3">
                <form action="{{ route('admin.gallery.update', $photo) }}" method="POST" class="space-y-2">
                    @csrf @method('PUT')
                    <select name="category" class="w-full bg-cream rounded-lg px-2.5 py-1.5 text-xs outline-none">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ $photo->category === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="caption" value="{{ $photo->caption }}" placeholder="Caption" class="w-full bg-cream rounded-lg px-2.5 py-1.5 text-xs outline-none">
                    <div class="flex items-center justify-between gap-2 pt-1">
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" name="active" value="1" {{ $photo->active ? 'checked' : '' }} class="rounded border-gray-300 text-brand focus:ring-brand w-3.5 h-3.5">
                            <span class="text-[10px] font-bold uppercase text-ink-soft">Live</span>
                        </label>
                        <button type="submit" class="bg-cream hover:bg-brand hover:text-white text-ink text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-full transition-colors">Save</button>
                    </div>
                </form>
                <form action="{{ route('admin.gallery.destroy', $photo) }}" method="POST" onsubmit="return confirm('Delete this photo?')" class="mt-1.5">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full text-brand text-[10px] font-bold uppercase tracking-wider py-1 hover:underline">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

@endsection
