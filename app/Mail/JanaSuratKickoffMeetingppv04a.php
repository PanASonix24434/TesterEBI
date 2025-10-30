<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JanaSuratKickoffMeetingppv04a extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        // Use the dynamic subject from $this->data['meeting_title'], with fallback if empty
        $subject = 'Notifikasi ';
        if (isset($this->data['meeting_title']) && $this->data['meeting_title']) {
            $subject .= ': ' . $this->data['meeting_title'];
        }

        return $this->subject($subject)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->view('mail.JanaSuratKickoffMeetingppv04a')
                    ->with($this->data);
    }

    public function envelope(): Envelope
    {
        $subject = 'Notifikasi ';
        if (isset($this->data['meeting_title']) && $this->data['meeting_title']) {
            $subject .= ': ' . $this->data['meeting_title'];
        }
        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
            subject: $subject,
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
