<?php

namespace App\Mail;

use App\Models\CourseClass;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ClassStartingSoonMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public CourseClass $courseClass;
    public array $participant;

    /**
     * Create a new message instance.
     */
    public function __construct(CourseClass $courseClass, array $participant)
    {
        $this->courseClass = $courseClass;
        $this->participant = $participant;
    }

    /**
     * Get the message envelope.
     */
    public function getEnvelope(): Envelope
    {
        return new Envelope(
            subject: '[LMS] Sesi Kelas "' . $this->courseClass->title . '" Dimulai 15 Menit Lagi!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function getContent(): Content
    {
        return new Content(
            view: 'emails.class_starting_soon',
        );
    }
}
