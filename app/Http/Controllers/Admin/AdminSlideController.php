<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSlideController extends Controller
{
    public function index()
    {
        $slides = Slide::orderBy('order')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'media' => 'required|file|mimes:jpeg,png,jpg,webp,mp4|max:10240',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
        ]);

        $data = $request->except(['_token', 'media']);
        $data['order'] = Slide::max('order') + 1;

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $path = $file->store('slides', 'public');
            $data['media_path'] = $path;
            $data['media_type'] = $file->getClientMimeType() === 'video/mp4' ? 'video' : 'image';
        }

        Slide::create($data);

        return redirect()->route('admin.slides.index')->with('success', 'Slide ajouté avec succès.');
    }

    public function edit(Slide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'media' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4|max:10240',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
        ]);

        $data = $request->except(['_token', '_method', 'media']);

        if ($request->hasFile('media')) {
            if ($slide->media_path && !str_starts_with($slide->media_path, 'http')) {
                Storage::disk('public')->delete($slide->media_path);
            }
            $file = $request->file('media');
            $path = $file->store('slides', 'public');
            $data['media_path'] = $path;
            $data['media_type'] = $file->getClientMimeType() === 'video/mp4' ? 'video' : 'image';
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')->with('success', 'Slide mis à jour.');
    }

    public function destroy(Slide $slide)
    {
        if ($slide->media_path && !str_starts_with($slide->media_path, 'http')) {
            Storage::disk('public')->delete($slide->media_path);
        }
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Slide supprimé.');
    }
}