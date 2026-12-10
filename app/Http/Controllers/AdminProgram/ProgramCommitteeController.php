<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use App\Models\ProgramCommittee;
use App\Services\ImageOptimizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ProgramCommitteeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Fetch programs from Master API for name lookup
        $masterPrograms = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $masterPrograms = collect($response->json()['data']);
            }
        } catch (\Exception $e) {
            // Ignore API failure
        }

        $query = ProgramCommittee::latest();

        // Scope data by manageable program IDs
        if ($manageableIds !== '*') {
            if (empty($manageableIds)) {
                $committees = collect();
                return view('adminprogram.committees.index', compact('committees', 'search', 'masterPrograms'));
            }
            $query->whereIn('program_id', $manageableIds);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        $committees = $query->paginate(10);

        return view('adminprogram.committees.index', compact('committees', 'search', 'masterPrograms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Fetch manageable programs from Master API
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
                if ($manageableIds !== '*') {
                    $programs = $programs->whereIn('id', $manageableIds);
                }
            }
        } catch (\Exception $e) {
            // Local fallback programs if API fails
            if ($manageableIds === '*') {
                $programs = collect();
            } else {
                foreach ($manageableIds as $pid) {
                    $programs->push([
                        'id' => $pid,
                        'name' => 'Program #' . $pid
                    ]);
                }
            }
        }

        // Ensure we always have some program data
        if ($programs->isEmpty() && $manageableIds !== '*') {
            foreach ($manageableIds as $pid) {
                $programs->push([
                    'id' => $pid,
                    'name' => 'Program #' . $pid
                ]);
            }
        }

        return view('adminprogram.committees.create', compact('programs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        $request->validate([
            'program_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255', // Ex Officio, Divisi, Anggota, dll.
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'social.instagram' => 'nullable|string|max:255',
            'social.linkedin' => 'nullable|url|max:255',
        ]);

        // Authorization check
        if ($manageableIds !== '*') {
            if (!in_array($request->program_id, $manageableIds)) {
                abort(403, 'Anda tidak memiliki akses ke program ini.');
            }
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = ImageOptimizationService::storeOptimizedPhoto($request->file('photo'), 'committee_photos');
        }

        $socialMedia = $request->input('social') ? array_filter($request->input('social')) : null;

        ProgramCommittee::create([
            'program_id' => $request->program_id,
            'name' => $request->name,
            'role' => $request->role,
            'bio' => $request->bio,
            'photo_path' => $photoPath,
            'social_media' => $socialMedia,
        ]);

        return redirect()->route('adminprogram.committees.index')->with('success', 'Anggota panitia berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $committee = ProgramCommittee::findOrFail($id);
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Authorization check
        if ($manageableIds !== '*') {
            if (!in_array($committee->program_id, $manageableIds)) {
                abort(403, 'Anda tidak memiliki akses ke program ini.');
            }
        }

        // Fetch manageable programs from Master API
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
                if ($manageableIds !== '*') {
                    $programs = $programs->whereIn('id', $manageableIds);
                }
            }
        } catch (\Exception $e) {
            // Local fallback
        }

        if ($programs->isEmpty()) {
            if ($manageableIds === '*') {
                $programs->push([
                    'id' => $committee->program_id,
                    'name' => 'Program #' . $committee->program_id
                ]);
            } else {
                foreach ($manageableIds as $pid) {
                    $programs->push([
                        'id' => $pid,
                        'name' => 'Program #' . $pid
                    ]);
                }
            }
        }

        return view('adminprogram.committees.edit', compact('committee', 'programs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $committee = ProgramCommittee::findOrFail($id);
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        $request->validate([
            'program_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'social.instagram' => 'nullable|string|max:255',
            'social.linkedin' => 'nullable|url|max:255',
        ]);

        // Authorization check (old and new program_id)
        if ($manageableIds !== '*') {
            if (!in_array($committee->program_id, $manageableIds) || !in_array($request->program_id, $manageableIds)) {
                abort(403, 'Anda tidak memiliki akses ke program ini.');
            }
        }

        $photoPath = $committee->photo_path;
        if ($request->hasFile('photo')) {
            ImageOptimizationService::deleteWithVariants($photoPath);
            $photoPath = ImageOptimizationService::storeOptimizedPhoto($request->file('photo'), 'committee_photos');
        }

        $socialMedia = $request->input('social') ? array_filter($request->input('social')) : null;

        $committee->update([
            'program_id' => $request->program_id,
            'name' => $request->name,
            'role' => $request->role,
            'bio' => $request->bio,
            'photo_path' => $photoPath,
            'social_media' => $socialMedia,
        ]);

        return redirect()->route('adminprogram.committees.index')->with('success', 'Data panitia berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $committee = ProgramCommittee::findOrFail($id);
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Authorization check
        if ($manageableIds !== '*') {
            if (!in_array($committee->program_id, $manageableIds)) {
                abort(403, 'Anda tidak memiliki akses ke program ini.');
            }
        }

        if ($committee->photo_path) {
            Storage::disk('public')->delete($committee->photo_path);
        }

        $committee->delete();

        return redirect()->route('adminprogram.committees.index')->with('success', 'Anggota panitia berhasil dihapus!');
    }
}
