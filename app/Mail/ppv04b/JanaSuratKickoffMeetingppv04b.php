<?php

namespace App\Mail\ppv04b;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JanaSuratKickoffMeetingppv04b extends Mailable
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
                    ->view('mail.ppv04b.JanaSuratMeetingKickOff')
                    ->with($this->data);
    }

    public function envelope(): Envelope
    {
        $subject = 'Notifikasi ';
        if (isset($this->data['meeting_title']) && $this->data['meeting_title']) {
            $subject .= ': ' . $this->data['meeting_title'];
        }
        return new Envelope(
            subject: $subject,
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
