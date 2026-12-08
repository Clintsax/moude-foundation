<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CauseController extends Controller
{
    public function index()
    {
        return view('admin.causes.index', [
            'causes' => Cause::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.causes.form', ['cause' => new Cause]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['featured'] = $request->boolean('featured');
        $data['active'] = $request->boolean('active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('causes', 'public');
        }

        Cause::create($data);

        return redirect()->route('admin.causes.index')->with('success', 'Cause created.');
    }

    public function edit(Cause $cause)
    {
        return view('admin.causes.form', ['cause' => $cause]);
    }

    public function update(Request $request, Cause $cause)
    {
        $data = $this->validated($request);
        $data['featured'] = $request->boolean('featured');
        $data['active'] = $request->boolean('active');

        if ($request->hasFile('image')) {
            $this->deleteIfUploaded($cause->image);
            $data['image'] = $request->file('image')->store('causes', 'public');
        }

        $cause->update($data);

        return redirect()->route('admin.causes.index')->with('success', 'Cause updated.');
    }

    public function destroy(Cause $cause)
    {
        $this->deleteIfUploaded($cause->image);
        $cause->delete();

        return back()->with('success', 'Cause deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'goal_amount' => ['nullable', 'numeric', 'min:0'],
            'raised_amount' => ['nullable', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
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
