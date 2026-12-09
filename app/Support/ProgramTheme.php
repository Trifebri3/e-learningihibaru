<?php

namespace App\Support;

use App\Models\AdminProgramAccess;
use App\Models\Assignment;
use App\Models\Attendance;
use App\Models\ClassMaterial;
use App\Models\CourseClass;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ProgramTheme
{
    public const DEFAULT_COLOR = '#059669';

    public static function sanitize(?string $hex): string
    {
        $hex = trim((string) $hex);
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $hex)) {
            return strtolower($hex);
        }

        return self::DEFAULT_COLOR;
    }

    /**
     * Bangun palet 11 tingkat (50..950) harmonis dari satu warna hex utama.
     */
    public static function palette(?string $hex, ?int $programId = null, ?string $programName = null): array
    {
        $base = self::sanitize($hex);
        [$r, $g, $b] = self::hexToRgb($base);

        return [
            'program_id'   => $programId,
            'program_name' => $programName,
            'hex'          => $base,
            'rgb'          => "{$r}, {$g}, {$b}",
            'is_default'   => $base === self::DEFAULT_COLOR,
            'shades'       => [
                '50'  => self::mixRgb($r, $g, $b, 255, 255, 255, 0.93),
                '100' => self::mixRgb($r, $g, $b, 255, 255, 255, 0.84),
                '200' => self::mixRgb($r, $g, $b, 255, 255, 255, 0.68),
                '300' => self::mixRgb($r, $g, $b, 255, 255, 255, 0.46),
                '400' => self::mixRgb($r, $g, $b, 255, 255, 255, 0.22),
                '500' => self::mixRgb($r, $g, $b, 255, 255, 255, 0.08),
                '600' => $base,
                '700' => self::mixRgb($r, $g, $b, 15, 23, 42, 0.18),
                '800' => self::mixRgb($r, $g, $b, 15, 23, 42, 0.34),
                '900' => self::mixRgb($r, $g, $b, 15, 23, 42, 0.50),
                '950' => self::mixRgb($r, $g, $b, 9, 9, 11, 0.68),
            ],
        ];
    }

    /**
     * Ambil peta [program_id => ['name' => ..., 'theme_color' => ...]] dari API Portal Program.
     * Menggunakan cache sangat singkat (5 detik) & tidak menyimpan cache jika gagal/kosong,
     * sehingga perubahan warna di Portal Program langsung terasa real-time di E-Learning.
     */
    public static function fetchMasterProgramMap(): array
    {
        static $inMemoryMap = null;
        if ($inMemoryMap !== null) {
            return $inMemoryMap;
        }

        $cached = Cache::get('lms_master_program_themes_v2');
        if (is_array($cached) && !empty($cached)) {
            $inMemoryMap = $cached;
            return $inMemoryMap;
        }

        $apiUrl = rtrim((string) config('services.master.api_url', env('MASTER_API_URL', '')), '/');
        if ($apiUrl === '') {
            $inMemoryMap = [];
            return [];
        }

        try {
            $response = Http::withoutVerifying()->timeout(3)->get($apiUrl . '/programs');
            if (!$response->successful()) {
                $inMemoryMap = [];
                return [];
            }

            $items = $response->json('data') ?? [];
            $map = [];
            foreach ($items as $item) {
                if (!isset($item['id'])) {
                    continue;
                }
                $map[(int) $item['id']] = [
                    'id'          => (int) $item['id'],
                    'name'        => (string) ($item['name'] ?? ''),
                    'theme_color' => self::sanitize($item['theme_color'] ?? null),
                ];
            }

            if (!empty($map)) {
                Cache::put('lms_master_program_themes_v2', $map, 5);
            }

            $inMemoryMap = $map;
            return $map;
        } catch (\Throwable $e) {
            $inMemoryMap = [];
            return [];
        }
    }

    /**
     * Deteksi program aktif dari route / sesi agar warna tampilan E-Learning otomatis mengikuti tone warna program.
     */
    public static function resolveActiveTheme(?Request $request, string $context = 'participant'): array
    {
        $programId = self::detectProgramIdFromRequest($request, $context);
        $masterMap = self::fetchMasterProgramMap();
        $myPrograms = collect(session('my_programs', []));

        if ($programId === null) {
            if ($context === 'participant' && $myPrograms->count() === 1) {
                $only = $myPrograms->first();
                $programId = isset($only['program_id']) ? (int) $only['program_id'] : null;
            } elseif ($context === 'admin_program' && Auth::check()) {
                $managedIds = AdminProgramAccess::where('user_id', Auth::id())->pluck('program_id')->unique()->values();
                if ($managedIds->count() === 1) {
                    $programId = (int) $managedIds->first();
                }
            }
        }

        if ($programId === null) {
            return self::palette(self::DEFAULT_COLOR);
        }

        $sessionProg = $myPrograms->firstWhere('program_id', $programId);
        $masterProg = $masterMap[$programId] ?? null;

        $color = $masterProg['theme_color']
            ?? ($sessionProg['theme_color'] ?? null)
            ?? self::DEFAULT_COLOR;

        $name = $masterProg['name']
            ?? ($sessionProg['program_name'] ?? null);

        return self::palette($color, $programId, $name);
    }

    /**
     * Ambil warna per program untuk daftar kartu program di dashboard peserta.
     */
    public static function resolveColorForProgram(int $programId, ?string $fallbackHex = null): array
    {
        $masterMap = self::fetchMasterProgramMap();
        $hex = $masterMap[$programId]['theme_color'] ?? $fallbackHex ?? self::DEFAULT_COLOR;
        $name = $masterMap[$programId]['name'] ?? null;

        return self::palette($hex, $programId, $name);
    }

    private static function detectProgramIdFromRequest(?Request $request, string $context): ?int
    {
        if (!$request) {
            return null;
        }

        if ($request->filled('program_id') && is_numeric($request->query('program_id'))) {
            return (int) $request->query('program_id');
        }

        $route = $request->route();
        if (!$route) {
            return null;
        }

        $routeName = (string) ($route->getName() ?? '');

        if ($routeName === 'program.dashboard') {
            $id = $route->parameter('id');
            return is_numeric($id) ? (int) $id : null;
        }

        if ($route->hasParameter('programId')) {
            $pid = $route->parameter('programId');
            return is_numeric($pid) ? (int) $pid : null;
        }

        if ($route->hasParameter('program')) {
            $p = $route->parameter('program');
            if (is_numeric($p)) {
                return (int) $p;
            }
            if (is_object($p) && isset($p->id)) {
                return (int) $p->id;
            }
        }

        if ($route->hasParameter('class')) {
            $c = $route->parameter('class');
            if ($c instanceof CourseClass) {
                return (int) $c->program_id;
            }
            if (is_numeric($c)) {
                return CourseClass::where('id', (int) $c)->value('program_id') ?: null;
            }
        }

        if ($route->hasParameter('classId')) {
            $cid = $route->parameter('classId');
            if (is_numeric($cid)) {
                return CourseClass::where('id', (int) $cid)->value('program_id') ?: null;
            }
        }

        if ($route->hasParameter('materialId')) {
            $mid = $route->parameter('materialId');
            if (is_numeric($mid)) {
                return ClassMaterial::with('courseClass')->find((int) $mid)?->courseClass?->program_id;
            }
        }

        if ($route->hasParameter('assignmentId')) {
            $aid = $route->parameter('assignmentId');
            if (is_numeric($aid)) {
                return Assignment::with('courseClass')->find((int) $aid)?->courseClass?->program_id;
            }
        }

        if ($route->hasParameter('quizId')) {
            $qid = $route->parameter('quizId');
            if (is_numeric($qid)) {
                return Quiz::with('courseClass')->find((int) $qid)?->courseClass?->program_id;
            }
        }

        if ($route->hasParameter('attendanceId')) {
            $attId = $route->parameter('attendanceId');
            if (is_numeric($attId)) {
                return Attendance::with('courseClass')->find((int) $attId)?->courseClass?->program_id;
            }
        }

        return null;
    }

    private static function hexToRgb(string $hex): array
    {
        $clean = ltrim($hex, '#');

        return [
            hexdec(substr($clean, 0, 2)),
            hexdec(substr($clean, 2, 2)),
            hexdec(substr($clean, 4, 2)),
        ];
    }

    private static function mixRgb(int $r1, int $g1, int $b1, int $r2, int $g2, int $b2, float $weight): string
    {
        $r = (int) round($r1 * (1 - $weight) + $r2 * $weight);
        $g = (int) round($g1 * (1 - $weight) + $g2 * $weight);
        $b = (int) round($b1 * (1 - $weight) + $b2 * $weight);

        return sprintf('#%02x%02x%02x', max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
    }
}
