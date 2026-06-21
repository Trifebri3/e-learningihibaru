<?php

namespace App\Mail;

use App\Models\Assignment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AssignmentReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Assignment $assignment;
    public array $participant;

    /**
     * Create a new message instance.
     */
    public function __construct(Assignment $assignment, array $participant)
    {
        $this->assignment = $assignment;
        $this->participant = $participant;
    }

    /**
     * Get the message envelope.
     */
    public function getEnvelope(): Envelope
    {
        return new Envelope(
            subject: '[LMS] H-1 Batas Pengumpulan Tugas: "' . $this->assignment->title . '"',
        );
    }

    /**
     * Get the message content definition.
     */
    public function getContent(): Content
    {
        return new Content(
            view: 'emails.assignment_reminder',
        );
    }
}
