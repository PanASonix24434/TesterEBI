<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovalLetter extends Mailable
{
    use Queueable, SerializesModels;

    public $resultDetails;

    /**
     * Create a new message instance.
     *
     * @param array $resultDetails
     */
    public function __construct()
    {
  
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Notifisaki Surat Kelulusan')
            ->view('emails.approval_letter');
        
    }
}
