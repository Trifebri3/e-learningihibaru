<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ComplaintRespondedMail;
use App\Models\Complaint;
use App\Services\CareClientService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ComplaintApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::query()->latest();

        if ($request->filled('type')) {
            $query->where('type', strtoupper((string) $request->query('type')));
        }
        if ($request->filled('status')) {
            $query->where('status', strtolower((string) $request->query('status')));
        }
        if ($request->filled('program_id')) {
            $query->where('program_id', (int) $request->query('program_id'));
        }
        if ($request->filled('user_email')) {
            $query->where('user_email', (string) $request->query('user_email'));
        }
        if ($request->filled('search')) {
            $s = '%' . trim((string) $request->query('search')) . '%';
            $query->where(function ($q) use ($s) {
                $q->where('subject', 'like', $s)
                    ->orWhere('content', 'like', $s)
                    ->orWhere('user_name', 'like', $s)
                    ->orWhere('user_email', 'like', $s)
                    ->orWhere('program_name', 'like', $s);
            });
        }

        $perPage = min(max((int) $request->query('per_page', 20), 1), 100);
        $complaints = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'summary' => [
                'total' => Complaint::count(),
                'pending' => Complaint::where('status', 'pending')->count(),
                'processed' => Complaint::where('status', 'processed')->count(),
                'resolved' => Complaint::where('status', 'resolved')->count(),
            ],
            'data' => $complaints,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'email', 'max:255'],
            'user_nip' => ['nullable', 'string', 'max:100'],
            'type' => ['required', 'in:IT,PROGRAM,PELANGGARAN,LAINNYA'],
            'offender_name' => ['nullable', 'string', 'max:255'],
            'program_id' => ['nullable', 'integer'],
            'program_name' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'evidence_link' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', 'in:pending,processed,resolved'],
            'sync_to_care' => ['nullable', 'boolean'],
        ]);

        $complaint = Complaint::create([
            'user_id' => $validated['user_id'] ?? 0,
            'user_name' => $validated['user_name'],
            'user_email' => $validated['user_email'],
            'user_nip' => $validated['user_nip'] ?? null,
            'type' => $validated['type'],
            'offender_name' => $validated['type'] === 'PELANGGARAN' ? ($validated['offender_name'] ?? null) : null,
            'program_id' => $validated['program_id'] ?? null,
            'program_name' => $validated['program_name'] ?? null,
            'subject' => $validated['subject'],
            'content' => $validated['content'],
            'evidence_link' => $validated['evidence_link'] ?? null,
            'status' => $validated['status'] ?? 'pending',
        ]);

        $careTicket = null;
        if (($validated['sync_to_care'] ?? true) && !app()->runningUnitTests()) {
            $careResp = CareClientService::submitTicket([
                'source' => 'elearning',
                'service_type' => $complaint->type === 'IT' ? 'technical_support' : (in_array($complaint->type, ['PROGRAM', 'PELANGGARAN'], true) ? 'complaint' : 'consultation'),
                'subject' => $complaint->subject,
                'description' => $complaint->content,
                'user' => [
                    'external_id' => 'EL-' . $complaint->user_id,
                    'name' => $complaint->user_name,
                    'email' => $complaint->user_email,
                ],
                'context' => [
                    'platform' => 'E-Learning',
                    'legacy_complaint_id' => $complaint->id,
                    'type' => $complaint->type,
                    'program_id' => $complaint->program_id,
                    'program_name' => $complaint->program_name,
                    'evidence_link' => $complaint->evidence_link,
                ],
            ]);
            $careTicket = $careResp['ticket'] ?? null;
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dibuat.',
            'data' => $complaint,
            'care_ticket' => $careTicket,
        ], 201);
    }

    public function show($id)
    {
        $complaint = Complaint::with('responder:id,name,email')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $complaint,
        ]);
    }

    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'type' => ['sometimes', 'in:IT,PROGRAM,PELANGGARAN,LAINNYA'],
            'offender_name' => ['nullable', 'string', 'max:255'],
            'program_id' => ['nullable', 'integer'],
            'program_name' => ['nullable', 'string', 'max:255'],
            'subject' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
            'evidence_link' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'in:pending,processed,resolved'],
            'admin_response' => ['nullable', 'string'],
        ]);

        if (array_key_exists('admin_response', $validated) && !empty($validated['admin_response'])) {
            $validated['responded_at'] = $complaint->responded_at ?? now();
        }

        $complaint->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil diperbarui.',
            'data' => $complaint->fresh(),
        ]);
    }

    public function respond(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'admin_response' => ['required', 'string'],
            'status' => ['required', 'in:processed,resolved'],
            'notify_email' => ['nullable', 'boolean'],
        ]);

        $complaint->update([
            'admin_response' => $validated['admin_response'],
            'status' => $validated['status'],
            'responded_at' => now(),
        ]);

        if ($validated['notify_email'] ?? true) {
            try {
                Mail::to($complaint->user_email)->send(new ComplaintRespondedMail($complaint));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email tanggapan complaint API: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Tanggapan pengaduan berhasil disimpan.',
            'data' => $complaint->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dihapus.',
        ]);
    }
}
