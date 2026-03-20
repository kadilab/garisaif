<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $images = Gallery::where('type', 'image')->orderByDesc('created_at')->get();
        $videos = Gallery::where('type', 'video')->orderByDesc('created_at')->get();
        return view('admin.gallery.index', compact('images', 'videos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:image,video',
            'category' => 'required|in:before_after,general,transformation',
            'file' => 'required|file|max:51200',
        ]);

        if ($request->file('file')) {
            $folder = $validated['type'] === 'image' ? 'gallery/images' : 'gallery/videos';
            $validated['file_path'] = $request->file('file')->store($folder, 'public');
        }

        unset($validated['file']);
        Gallery::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Média ajouté avec succès.');
    }

    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->file_path);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Média supprimé avec succès.');
    }
}
