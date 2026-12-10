<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use App\Models\Speaker;
use App\Services\ImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpeakerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Speaker::latest();

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        $speakers = $query->paginate(10);

        return view('adminprogram.speakers.index', compact('speakers', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('adminprogram.speakers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'social.instagram' => 'nullable|string|max:255',
            'social.linkedin' => 'nullable|url|max:255',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = ImageOptimizationService::storeOptimizedPhoto($request->file('photo'), 'speaker_photos');
        }

        $socialMedia = $request->input('social') ? array_filter($request->input('social')) : null;

        Speaker::create([
            'name' => $request->name,
            'bio' => $request->bio,
            'photo_path' => $photoPath,
            'social_media' => $socialMedia,
        ]);

        return redirect()->route('adminprogram.speakers.index')->with('success', 'Narasumber berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Speaker $speaker)
    {
        return view('adminprogram.speakers.edit', compact('speaker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Speaker $speaker)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'social.instagram' => 'nullable|string|max:255',
            'social.linkedin' => 'nullable|url|max:255',
        ]);

        $photoPath = $speaker->photo_path;
        if ($request->hasFile('photo')) {
            ImageOptimizationService::deleteWithVariants($photoPath);
            $photoPath = ImageOptimizationService::storeOptimizedPhoto($request->file('photo'), 'speaker_photos');
        }

        $socialMedia = $request->input('social') ? array_filter($request->input('social')) : null;

        $speaker->update([
            'name' => $request->name,
            'bio' => $request->bio,
            'photo_path' => $photoPath,
            'social_media' => $socialMedia,
        ]);

        return redirect()->route('adminprogram.speakers.index')->with('success', 'Data narasumber berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Speaker $speaker)
    {
        if ($speaker->photo_path) {
            Storage::disk('public')->delete($speaker->photo_path);
        }

        $speaker->delete();

        return redirect()->route('adminprogram.speakers.index')->with('success', 'Narasumber berhasil dihapus!');
    }
}
