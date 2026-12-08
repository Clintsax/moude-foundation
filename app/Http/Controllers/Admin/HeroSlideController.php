<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        return view('admin.slides.index', [
            'slides' => HeroSlide::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.slides.form', ['slide' => new HeroSlide]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $request->file('image')->store('slides', 'public');
        $data['active'] = $request->boolean('active');

        HeroSlide::create($data);

        return redirect()->route('admin.slides.index')->with('success', 'Hero slide created.');
    }

    public function edit(HeroSlide $slide)
    {
        return view('admin.slides.form', ['slide' => $slide]);
    }

    public function update(Request $request, HeroSlide $slide)
    {
        $data = $this->validated($request, false);
        $data['active'] = $request->boolean('active');

        if ($request->hasFile('image')) {
            $this->deleteIfUploaded($slide->image);
            $data['image'] = $request->file('image')->store('slides', 'public');
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')->with('success', 'Hero slide updated.');
    }

    public function destroy(HeroSlide $slide)
    {
        $this->deleteIfUploaded($slide->image);
        $slide->delete();

        return back()->with('success', 'Hero slide deleted.');
    }

    private function validated(Request $request, bool $imageRequired = true): array
    {
        return $request->validate([
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'max:4096'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'heading' => ['required', 'string', 'max:255'],
            'heading_accent' => ['nullable', 'string', 'max:255'],
            'subtext' => ['nullable', 'string', 'max:1000'],
            'primary_label' => ['nullable', 'string', 'max:100'],
            'primary_url' => ['nullable', 'string', 'max:255'],
            'secondary_label' => ['nullable', 'string', 'max:100'],
            'secondary_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function deleteIfUploaded(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
