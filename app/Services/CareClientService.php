<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CareClientService
{
    public static function submitTicket(array $payload): array
    {
        $careUrl = rtrim((string) env('CARE_URL', 'https://care.instituthijauindonesia.or.id'), '/');
        $careKey = (string) env('CARE_CLIENT_KEY', 'ihi-care-integration-key');

        try {
            $resp = Http::timeout(6)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'X-CARE-CLIENT-KEY' => $careKey,
                ])
                ->post($careUrl . '/api/v1/tickets', $payload);

            if ($resp->successful()) {
                return $resp->json();
            }

            return [
                'success' => false,
                'message' => $resp->json('message') ?? 'Gagal mengirim tiket ke CARE.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Layanan CARE sedang tidak terjangkau: ' . $e->getMessage(),
            ];
        }
    }

    public static function syncComplaintStatus(int $legacyComplaintId, string $status, ?string $responseNote = null): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $careUrl = rtrim((string) env('CARE_URL', 'https://care.instituthijauindonesia.or.id'), '/');
        $careKey = (string) env('CARE_CLIENT_KEY', 'ihi-care-integration-key');

        try {
            $listResp = Http::timeout(5)
                ->withHeaders(['Accept' => 'application/json', 'X-CARE-CLIENT-KEY' => $careKey])
                ->get($careUrl . '/api/v1/tickets', ['source' => 'elearning', 'per_page' => 50]);

            if (!$listResp->successful()) {
                return;
            }

            $tickets = $listResp->json('data.data') ?? $listResp->json('tickets') ?? [];
            $matched = collect($tickets)->first(function ($t) use ($legacyComplaintId) {
                return (int) ($t['context']['legacy_complaint_id'] ?? 0) === $legacyComplaintId;
            });

            if (!$matched || empty($matched['ticket_number'])) {
                return;
            }

            $ticketNumber = $matched['ticket_number'];
            $careStatus = $status === 'resolved' ? 'resolved' : 'in_progress';

            if ($responseNote) {
                Http::timeout(5)
                    ->withHeaders(['Accept' => 'application/json', 'X-CARE-CLIENT-KEY' => $careKey])
                    ->post($careUrl . '/api/v1/tickets/' . $ticketNumber . '/messages', [
                        'sender_type' => 'agent',
                        'sender_name' => 'Admin E-Learning',
                        'channel' => 'web',
                        'body' => $responseNote,
                    ]);
            }

            Http::timeout(5)
                ->withHeaders(['Accept' => 'application/json', 'X-CARE-CLIENT-KEY' => $careKey])
                ->patch($careUrl . '/api/v1/tickets/' . $ticketNumber, [
                    'status' => $careStatus,
                ]);
        } catch (\Throwable $e) {
            // Abaikan kegagalan jaringan sinkronisasi agar flow admin tetap lancar
        }
    }
}
