<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseClass;
use App\Models\ClassMaterial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ClassMaterialController extends Controller
{
    /**
     * Helper Keamanan: Memastikan Admin hanya mengelola materi dari kelas miliknya
     */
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

        $materials = ClassMaterial::where('course_class_id', $classId)
                                  ->orderBy('order_number', 'asc')
                                  ->get();

        return view('adminprogram.materials.index', compact('courseClass', 'materials'));
    }

    public function create($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $lastOrder = ClassMaterial::where('course_class_id', $classId)->max('order_number') ?? 0;
        $nextOrder = $lastOrder + 1;

        return view('adminprogram.materials.create', compact('courseClass', 'nextOrder'));
    }

    public function store(Request $request, $classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'required|integer',
            'blocks' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $processedBlocks = [];

            foreach ($request->blocks as $index => $block) {
                $newBlock = [
                    'id' => 'block-' . uniqid(),
                    'type' => $block['type'],
                ];

                // 1. Logika untuk File Upload Lokal
                if (in_array($block['type'], ['video', 'audio', 'image'])) {
                    if ($request->hasFile("blocks.{$index}.file")) {
                        $path = $request->file("blocks.{$index}.file")->store('class_media/' . $block['type'], 'public');
                        $newBlock['url'] = $path;
                    } else {
                        Log::warning("File upload missing for block {$index} of type {$block['type']}. All files in request: " . json_encode(array_keys($request->allFiles())) . " | Request data: " . json_encode($request->all()));
                        throw new \Exception("File wajib diunggah untuk tipe konten: " . strtoupper($block['type']) . " (Blok " . ($index + 1) . ")");
                    }

                    if ($block['type'] === 'image' && isset($block['caption'])) {
                        $newBlock['caption'] = $block['caption'];
                    }

                    if (in_array($block['type'], ['video', 'audio'])) {
                        $newBlock['duration_required'] = true;
                    }

                // 2. Logika BARU untuk YouTube Link (Tanpa Upload)
                } elseif ($block['type'] === 'youtube') {
                    if (empty($block['url'])) {
                        throw new \Exception("Link YouTube wajib diisi pada blok urutan ke-" . ($index + 1));
                    }
                    $newBlock['url'] = $block['url'];
                    $newBlock['duration_required'] = true;

                // 2a. Logika untuk Tautan / Link (Tanpa Upload)
                } elseif ($block['type'] === 'link') {
                    if (empty($block['url'])) {
                        throw new \Exception("Link URL wajib diisi pada blok urutan ke-" . ($index + 1));
                    }
                    $newBlock['url'] = $block['url'];
                    $newBlock['label'] = $block['label'] ?? $block['url'];

                // 3. Logika untuk Teks dan Subtitle
                } else {
                    if (empty($block['content'])) {
                        throw new \Exception("Isi teks/subtitle tidak boleh kosong.");
                    }
                    $newBlock['content'] = $block['content'];
                }

                $processedBlocks[] = $newBlock;
            }

            ClassMaterial::create([
                'course_class_id' => $courseClass->id,
                'title' => $request->title,
                'brief_summary' => $request->brief_summary,
                'content_blocks' => $processedBlocks,
                'order_number' => $request->order_number,
                'is_mandatory' => $request->has('is_mandatory'),
            ]);

            DB::commit();
            return redirect()->route('adminprogram.classes.materials.index', $classId)
                             ->with('success', 'Modul materi berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Store Material: " . $e->getMessage() . " | Line: " . $e->getLine());
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $material = ClassMaterial::findOrFail($id);

        return view('adminprogram.materials.edit', compact('courseClass', 'material'));
    }

    public function update(Request $request, $classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $material = ClassMaterial::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'order_number' => 'required|integer',
            'blocks' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $processedBlocks = [];

            foreach ($request->blocks as $index => $block) {
                $newBlock = [
                    'id' => $block['id'] ?? 'block-' . uniqid(),
                    'type' => $block['type'],
                ];

                // 1. Logika untuk File Upload Lokal
                if (in_array($block['type'], ['video', 'audio', 'image'])) {
                    if ($request->hasFile("blocks.{$index}.file")) {
                        if (!empty($block['old_url'])) {
                            Storage::disk('public')->delete($block['old_url']);
                        }
                        $path = $request->file("blocks.{$index}.file")->store('class_media/' . $block['type'], 'public');
                        $newBlock['url'] = $path;
                    } else {
                        if (empty($block['old_url'])) {
                            throw new \Exception("File lama tidak ditemukan dan tidak ada file baru yang diupload.");
                        }
                        $newBlock['url'] = $block['old_url'];
                    }

                    if ($block['type'] === 'image' && isset($block['caption'])) {
                        $newBlock['caption'] = $block['caption'];
                    }
                    if (in_array($block['type'], ['video', 'audio'])) {
                        $newBlock['duration_required'] = true;
                    }

                // 2. Logika BARU untuk YouTube (Update)
                } elseif ($block['type'] === 'youtube') {
                    if (empty($block['url'])) {
                        throw new \Exception("Link YouTube wajib diisi pada blok urutan ke-" . ($index + 1));
                    }
                    $newBlock['url'] = $block['url'];
                    $newBlock['duration_required'] = true;

                // 2a. Logika untuk Tautan / Link (Update)
                } elseif ($block['type'] === 'link') {
                    if (empty($block['url'])) {
                        throw new \Exception("Link URL wajib diisi pada blok urutan ke-" . ($index + 1));
                    }
                    $newBlock['url'] = $block['url'];
                    $newBlock['label'] = $block['label'] ?? $block['url'];

                // 3. Logika untuk Teks dan Subtitle
                } else {
                    if (empty($block['content'])) {
                        throw new \Exception("Isi teks/subtitle tidak boleh kosong.");
                    }
                    $newBlock['content'] = $block['content'];
                }

                $processedBlocks[] = $newBlock;
            }

            // Hapus file media lokal jika bloknya dihapus (YouTube tidak masuk sini karena bukan file lokal)
            $oldUrls = collect($material->content_blocks)
                        ->whereIn('type', ['video', 'audio', 'image'])
                        ->pluck('url')->toArray();

            $newUrls = collect($processedBlocks)
                        ->whereIn('type', ['video', 'audio', 'image'])
                        ->pluck('url')->toArray();

            $deletedUrls = array_diff($oldUrls, $newUrls);
            foreach ($deletedUrls as $urlToDelete) {
                Storage::disk('public')->delete($urlToDelete);
            }

            $material->update([
                'title' => $request->title,
                'brief_summary' => $request->brief_summary,
                'content_blocks' => $processedBlocks,
                'order_number' => $request->order_number,
                'is_mandatory' => $request->has('is_mandatory'),
            ]);

            DB::commit();
            return redirect()->route('adminprogram.classes.materials.index', $classId)
                             ->with('success', 'Materi berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Update Material: " . $e->getMessage() . " | Line: " . $e->getLine());
            return back()->with('error', 'Gagal update: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $material = ClassMaterial::findOrFail($id);

        try {
            if (is_array($material->content_blocks)) {
                foreach ($material->content_blocks as $block) {
                    // Hapus file HANYA jika tipenya media lokal, abaikan youtube
                    if (in_array($block['type'], ['video', 'audio', 'image']) && isset($block['url'])) {
                        Storage::disk('public')->delete($block['url']);
                    }
                }
            }

            $material->delete();
            return back()->with('success', 'Modul materi berhasil dihapus!');

        } catch (\Exception $e) {
            Log::error("Error Delete Material: " . $e->getMessage());
            return back()->with('error', 'Gagal menghapus materi.');
        }
    }
}
