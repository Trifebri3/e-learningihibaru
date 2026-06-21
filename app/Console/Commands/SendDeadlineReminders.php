<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CourseClass;
use App\Models\Assignment;
use App\Models\UserProgramStatus;
use App\Mail\ClassStartingSoonMail;
use App\Mail\AssignmentReminderMail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendDeadlineReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for classes starting in 15 minutes and assignments due in 24 hours (H-1)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting deadline reminders process...');

        // 1. Process Class Reminders (15 minutes before class starts)
        $this->processClassReminders();

        // 2. Process Assignment Reminders (H-1 / 24 hours before due date)
        $this->processAssignmentReminders();

        $this->info('Reminders process finished.');
    }

    private function processClassReminders()
    {
        $now = now();
        // Check classes starting in 15 minutes (using a window of 14-16 minutes to avoid slight cron drift issues)
        $targetTimeStart = $now->copy()->addMinutes(14);
        $targetTimeEnd = $now->copy()->addMinutes(16);

        $this->info("Checking classes starting between {$targetTimeStart->toDateTimeString()} and {$targetTimeEnd->toDateTimeString()}");

        // Fetch classes that execute today/tomorrow
        $classes = CourseClass::whereBetween('execution_date', [
            $now->toDateString(),
            $now->copy()->addDay()->toDateString()
        ])->get()->filter(function ($class) use ($targetTimeStart, $targetTimeEnd) {
            $classStart = Carbon::parse($class->execution_date->format('Y-m-d') . ' ' . $class->start_time);
            return $classStart->isBetween($targetTimeStart, $targetTimeEnd);
        });

        foreach ($classes as $class) {
            $this->info("Class found: {$class->title} starting at {$class->start_time} on {$class->execution_date->toDateString()}");
            $programId = $class->program_id;

            // Fetch participants from Central API
            $participants = $this->getProgramParticipants($programId);

            foreach ($participants as $participant) {
                // Check if user is deactivated locally
                $deactivated = UserProgramStatus::where('user_id', $participant['id'])
                    ->where('program_id', $programId)
                    ->where('status', 'deactivated')
                    ->exists();

                if ($deactivated) {
                    $this->line("Skipping deactivated user: {$participant['name']} (ID: {$participant['id']})");
                    continue;
                }

                if (!empty($participant['email'])) {
                    $this->info("Queuing class starting reminder to: {$participant['email']}");
                    Mail::to($participant['email'])->send(new ClassStartingSoonMail($class, $participant));
                }
            }
        }
    }

    private function processAssignmentReminders()
    {
        $now = now();
        // H-1: we can define a window of 24 hours (e.g. between 23 and 25 hours from now)
        $targetTimeStart = $now->copy()->addHours(23);
        $targetTimeEnd = $now->copy()->addHours(25);

        $this->info("Checking assignments due between {$targetTimeStart->toDateTimeString()} and {$targetTimeEnd->toDateTimeString()}");

        $assignments = Assignment::whereBetween('due_date', [$targetTimeStart, $targetTimeEnd])->get();

        foreach ($assignments as $assignment) {
            $this->info("Assignment found: {$assignment->title} due at {$assignment->due_date->toDateTimeString()}");
            $class = $assignment->courseClass;
            if (!$class) continue;

            $programId = $class->program_id;
            $participants = $this->getProgramParticipants($programId);

            foreach ($participants as $participant) {
                // Check if user is deactivated locally
                $deactivated = UserProgramStatus::where('user_id', $participant['id'])
                    ->where('program_id', $programId)
                    ->where('status', 'deactivated')
                    ->exists();

                if ($deactivated) {
                    continue;
                }

                // Check if already submitted
                $submission = \App\Models\AssignmentSubmission::where('assignment_id', $assignment->id)
                    ->where('user_id', $participant['id'])
                    ->first();

                $isPending = !$submission || $submission->status === 'rejected';

                if ($isPending) {
                    if (!empty($participant['email'])) {
                        $this->info("Queuing assignment reminder to: {$participant['email']}");
                        Mail::to($participant['email'])->send(new AssignmentReminderMail($assignment, $participant));
                    }
                }
            }
        }
    }

    private function getProgramParticipants($programId)
    {
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . "/programs/{$programId}/participants");
            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }
        } catch (\Exception $e) {
            $this->error("Failed to fetch participants for program {$programId}: " . $e->getMessage());
        }
        return [];
    }
}
