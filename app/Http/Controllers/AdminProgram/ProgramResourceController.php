<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProgramResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class ProgramResourceController extends Controller
{
    private function verifyOwnership($programId)
    {
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array((int)$programId, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program ini.');
        }
    }

    private function getProgramDetails($programId)
    {
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $program = collect($response->json()['data'])->firstWhere('id', (int)$programId);
                if ($program) return $program;
            }
        } catch (\Exception $e) {
            Log::error("Error fetching program details: " . $e->getMessage());
        }
        abort(404, 'Program tidak ditemukan di Master System.');
    }

    public function index($programId)
    {
        $this->verifyOwnership($programId);
        $program = $this->getProgramDetails($programId);

        $resources = ProgramResource::where('program_id', $programId)->latest()->get();
        return view('adminprogram.program_resources.index', compact('program', 'resources'));
    }

    public function create($programId)
    {
        $this->verifyOwnership($programId);
        $program = $this->getProgramDetails($programId);
        return view('adminprogram.program_resources.create', compact('program'));
    }

    public function store(Request $request, $programId)
    {
        $this->verifyOwnership($programId);
        $program = $this->getProgramDetails($programId);

        $request->validate([
            'title' => 'required|string|max:255',
            'items' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $processedItems = [];

            foreach ($request->items as $index => $item) {
                $newItem = [
                    'id' => 'res-' . uniqid(),
                    'type' => $item['type'],
                    'name' => $item['name'],
                ];

                if ($item['type'] === 'file') {
                    if (isset($item['file']) && $request->hasFile("items.{$index}.file")) {
                        $path = $request->file("items.{$index}.file")->store('program_resources', 'public');
                        $newItem['file_path'] = $path;
                    } else {
                        throw new \Exception("File wajib diunggah untuk item: " . $item['name']);
                    }
                } elseif ($item['type'] === 'link') {
                    if (empty($item['url'])) throw new \Exception("URL wajib diisi untuk link: " . $item['name']);
                    $newItem['url'] = $item['url'];
                }

                $processedItems[] = $newItem;
            }

            ProgramResource::create([
                'program_id' => $programId,
                'title' => $request->title,
                'description' => $request->description,
                'items' => $processedItems,
            ]);

            DB::commit();
            return redirect()->route('adminprogram.programs.resources.index', $programId)
                             ->with('success', 'Resource Program berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Store Program Resource: " . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($programId, $id)
    {
        $this->verifyOwnership($programId);
        $program = $this->getProgramDetails($programId);
        $resource = ProgramResource::findOrFail($id);

        return view('adminprogram.program_resources.edit', compact('program', 'resource'));
    }

    public function update(Request $request, $programId, $id)
    {
        $this->verifyOwnership($programId);
        $program = $this->getProgramDetails($programId);
        $resource = ProgramResource::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'items' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $processedItems = [];

            foreach ($request->items as $index => $item) {
                $newItem = [
                    'id' => $item['id'] ?? 'res-' . uniqid(),
                    'type' => $item['type'],
                    'name' => $item['name'],
                ];

                if ($item['type'] === 'file') {
                    if (isset($item['file']) && $request->hasFile("items.{$index}.file")) {
                        if (!empty($item['old_file_path'])) {
                            Storage::disk('public')->delete($item['old_file_path']);
                        }
                        $path = $request->file("items.{$index}.file")->store('program_resources', 'public');
                        $newItem['file_path'] = $path;
                    } else {
                        if (empty($item['old_file_path'])) throw new \Exception("File hilang pada item: " . $item['name']);
                        $newItem['file_path'] = $item['old_file_path'];
                    }
                } elseif ($item['type'] === 'link') {
                    $newItem['url'] = $item['url'];
                }

                $processedItems[] = $newItem;
            }

            // Hapus file fisik yang di-delete Admin dari form
            $oldFiles = collect($resource->items)->where('type', 'file')->pluck('file_path')->toArray();
            $newFiles = collect($processedItems)->where('type', 'file')->pluck('file_path')->toArray();
            $deletedFiles = array_diff($oldFiles, $newFiles);
            foreach ($deletedFiles as $fileToDelete) {
                Storage::disk('public')->delete($fileToDelete);
            }

            $resource->update([
                'title' => $request->title,
                'description' => $request->description,
                'items' => $processedItems,
            ]);

            DB::commit();
            return redirect()->route('adminprogram.programs.resources.index', $programId)
                             ->with('success', 'Resource Program berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Update Program Resource: " . $e->getMessage());
            return back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($programId, $id)
    {
        $this->verifyOwnership($programId);
        $resource = ProgramResource::findOrFail($id);

        try {
            if (is_array($resource->items)) {
                foreach ($resource->items as $item) {
                    if ($item['type'] === 'file' && isset($item['file_path'])) {
                        Storage::disk('public')->delete($item['file_path']);
                    }
                }
            }
            $resource->delete();
            return back()->with('success', 'Resource Program berhasil dihapus beserta filenya.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus resource program.');
        }
    }
}
