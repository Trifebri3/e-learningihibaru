<?php

namespace App\Http\Controllers;

use App\Models\CourseClass;
use App\Models\ProgramCommittee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicSpeakerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $selectedProgramId = $request->input('program_id');

        // 1. Fetch programs from Master API
        $programs = [];
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = $response->json()['data'];
            }
        } catch (\Exception $e) {
            // Fallback
        }

        // Fallback programs from local database if API fails or is empty
        if (empty($programs)) {
            $localProgramIds = CourseClass::distinct()->pluck('program_id');
            foreach ($localProgramIds as $pid) {
                $programs[] = [
                    'id' => $pid,
                    'name' => 'Program #' . $pid,
                ];
            }
        }

        // Get count of unique speakers for each program to show on the main list
        $classes = CourseClass::with('speakers')->get();
        foreach ($programs as $index => $prog) {
            $progId = $prog['id'];
            $progClasses = $classes->where('program_id', $progId);
            $uniqueSpeakersKeys = collect();
            foreach ($progClasses as $class) {
                foreach ($class->speakers as $speaker) {
                    $key = $speaker->speaker_id ? 'master_' . $speaker->speaker_id : 'local_' . Str::slug($speaker->name);
                    $uniqueSpeakersKeys->put($key, true);
                }
            }
            $programs[$index]['speaker_count'] = $uniqueSpeakersKeys->count();
        }

        // Handle case: Program is selected
        if ($selectedProgramId) {
            $currentProgram = collect($programs)->firstWhere('id', $selectedProgramId);
            if (!$currentProgram) {
                return redirect()->route('public.speakers.index');
            }

            // Get classes for this program
            $progClasses = $classes->where('program_id', $selectedProgramId);

            // Gather unique speakers
            $speakers = collect();
            foreach ($progClasses as $class) {
                foreach ($class->speakers as $speaker) {
                    $key = $speaker->speaker_id ? 'master_' . $speaker->speaker_id : 'local_' . Str::slug($speaker->name);
                    
                    if (!$speakers->has($key)) {
                        // Apply search filter if present
                        if (!empty($search)) {
                            $match = stripos($speaker->name, $search) !== false || stripos($speaker->bio ?? '', $search) !== false;
                            if (!$match) {
                                continue;
                            }
                        }
                        $speakers->put($key, $speaker);
                    }
                }
            }

            // Paginate the speakers collection
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 6;
            $currentItems = $speakers->slice(($currentPage - 1) * $perPage, $perPage)->values();
            
            $paginatedSpeakers = new LengthAwarePaginator(
                $currentItems,
                $speakers->count(),
                $perPage,
                $currentPage,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'query' => $request->query()
                ]
            );

            // Fetch program committees (Tim Panitia)
            $committees = ProgramCommittee::where('program_id', $selectedProgramId)->latest()->get();

            return view('public.speakers.index', [
                'mode' => 'speakers',
                'program' => $currentProgram,
                'speakers' => $paginatedSpeakers,
                'committees' => $committees,
                'search' => $search,
            ]);
        }

        // Handle case: Show Programs List
        // Filter programs by search term if search is active
        $filteredPrograms = collect($programs);
        if (!empty($search)) {
            $filteredPrograms = $filteredPrograms->filter(function ($prog) use ($search) {
                $name = $prog['name'] ?? $prog['program_name'] ?? '';
                return stripos($name, $search) !== false;
            });
        }

        // Paginate programs list
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 6;
        $currentItems = $filteredPrograms->slice(($currentPage - 1) * $perPage, $perPage)->values();
        
        $paginatedPrograms = new LengthAwarePaginator(
            $currentItems,
            $filteredPrograms->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query()
            ]
        );

        return view('public.speakers.index', [
            'mode' => 'programs',
            'programs' => $paginatedPrograms,
            'search' => $search,
        ]);
    }
}
