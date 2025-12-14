<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PeralatanTambahanDecisionMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $application;
    protected $applicantName;
    protected $vesselNo;
    protected $referenceNo;
    protected $equipmentType;
    protected $isApproved;
    protected $pinNumber;

    /**
     * Create a new message instance.
     */
    public function __construct($application, $applicantName, $vesselNo, $referenceNo, $equipmentType, $isApproved, $pinNumber = null)
    {
        $this->application = $application;
        $this->applicantName = $applicantName;
        $this->vesselNo = $vesselNo;
        $this->referenceNo = $referenceNo;
        $this->equipmentType = $equipmentType;
        $this->isApproved = $isApproved;
        $this->pinNumber = $pinNumber;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->isApproved 
            ? 'KELULUSAN PERMOHONAN PERALATAN TAMBAHAN - SISTEM E-LESEN PERIKANAN'
            : 'KEPUTUSAN PERMOHONAN PERALATAN TAMBAHAN - SISTEM E-LESEN PERIKANAN';
            
        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.peralatan_tambahan_decision',
            with: [
                'applicantName' => $this->applicantName,
                'vesselNo' => $this->vesselNo,
                'referenceNo' => $this->referenceNo,
                'equipmentType' => $this->equipmentType,
                'isApproved' => $this->isApproved,
                'pinNumber' => $this->pinNumber,
                'decisionDate' => now()->format('d/m/Y'),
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
