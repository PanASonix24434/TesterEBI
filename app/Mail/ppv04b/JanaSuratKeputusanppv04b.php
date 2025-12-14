<?php

namespace App\Mail\ppv04b;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JanaSuratKeputusanppv04b extends Mailable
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
        $subject = 'Surat Keputusan ';
        if (isset($this->data['mail_title']) && $this->data['mail_title']) {
            $subject .= ': ' . $this->data['mail_title'];
        }

        return $this->subject($subject)
                    ->view('Mail.ppv04b.JanaSuratKeputusan')
                    ->with($this->data);
    }

    public function envelope(): Envelope
    {
        $subject = 'Surat Keputusan ';
        if (isset($this->data['mail_title']) && $this->data['mail_title']) {
            $subject .= ': ' . $this->data['mail_title'];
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
