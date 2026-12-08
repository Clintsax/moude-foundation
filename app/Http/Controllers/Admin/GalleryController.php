<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.gallery.index', [
            'photos' => GalleryPhoto::orderBy('sort_order')->get(),
            'categories' => GalleryPhoto::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:4096'],
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(GalleryPhoto::CATEGORIES))],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $maxSort = GalleryPhoto::max('sort_order') ?? 0;

        foreach ($request->file('images') as $i => $file) {
            GalleryPhoto::create([
                'image' => $file->store('gallery', 'public'),
                'category' => $data['category'],
                'caption' => $data['caption'],
                'sort_order' => $maxSort + $i + 1,
                'active' => true,
            ]);
        }

        return back()->with('success', count($request->file('images')) . ' photo(s) added to the gallery.');
    }

    public function update(Request $request, GalleryPhoto $photo)
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'in:' . implode(',', array_keys(GalleryPhoto::CATEGORIES))],
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['active'] = $request->boolean('active');

        $photo->update($data);

        return back()->with('success', 'Photo updated.');
    }

    public function destroy(GalleryPhoto $photo)
    {
        if (! str_starts_with($photo->image, 'images/') && Storage::disk('public')->exists($photo->image)) {
            Storage::disk('public')->delete($photo->image);
        }

        $photo->delete();

        return back()->with('success', 'Photo deleted.');
    }
}
