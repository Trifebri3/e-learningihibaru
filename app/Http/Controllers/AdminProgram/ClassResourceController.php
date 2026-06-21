<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseClass;
use App\Models\ClassResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClassResourceController extends Controller
{
    private function verifyOwnership($courseClass)
    {
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array($courseClass->program_id, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program dari kelas ini.');
        }
    }

    public function index($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $resources = ClassResource::where('course_class_id', $classId)->latest()->get();
        return view('adminprogram.resources.index', compact('courseClass', 'resources'));
    }

    public function create($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        return view('adminprogram.resources.create', compact('courseClass'));
    }

    public function store(Request $request, $classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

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
                        $path = $request->file("items.{$index}.file")->store('class_resources', 'public');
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

            ClassResource::create([
                'course_class_id' => $courseClass->id,
                'title' => $request->title,
                'description' => $request->description,
                'items' => $processedItems,
            ]);

            DB::commit();
            return redirect()->route('adminprogram.classes.resources.index', $classId)
                             ->with('success', 'Kumpulan Resource berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Store Resource: " . $e->getMessage());
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $resource = ClassResource::findOrFail($id);

        return view('adminprogram.resources.edit', compact('courseClass', 'resource'));
    }

    public function update(Request $request, $classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $resource = ClassResource::findOrFail($id);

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
                        $path = $request->file("items.{$index}.file")->store('class_resources', 'public');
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
            return redirect()->route('adminprogram.classes.resources.index', $classId)
                             ->with('success', 'Resource berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $resource = ClassResource::findOrFail($id);

        try {
            if (is_array($resource->items)) {
                foreach ($resource->items as $item) {
                    if ($item['type'] === 'file' && isset($item['file_path'])) {
                        Storage::disk('public')->delete($item['file_path']);
                    }
                }
            }
            $resource->delete();
            return back()->with('success', 'Kumpulan Resource berhasil dihapus beserta filenya.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus resource.');
        }
    }
}
