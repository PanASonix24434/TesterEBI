<?php

namespace App\Mail\PP_GK_01;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifyInspection extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $data; 
    protected $title;
    public function __construct($data)
    {
        $this->data = $data;
        $this->title = "SURAT PEMERIKSAAN LPI";
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.PP_GK_01.notifyinspection',
            with: [
                'title'=>$this->title,
                'name' => $this->data['name'],
                'icno' => $this->data['icno'],
                'tarikh' => $this->data['tarikh'],
                'masa' => $this->data['masa']
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
