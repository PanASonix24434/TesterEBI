<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationNoPinMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $data; 
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('No Pin Permohonan Pertukaran Peralatan Tangkap Utama')
                    ->view('mail.tukar-peralatan-no-pin')
                    ->with([
                        // 'icno' => sprintf('%06d', $this->data['icno']),
                        // 'password' => $this->data['password'],
                    ]);
    }
}
