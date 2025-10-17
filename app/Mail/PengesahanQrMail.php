<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PengesahanQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public $permohonan;
    public $qrCodeSvg;
    public $pdfContent;

    public function __construct($permohonan, $qrCodeSvg, $pdfContent)
    {
        $this->permohonan = $permohonan;
        $this->qrCodeSvg = $qrCodeSvg;
        $this->pdfContent = $pdfContent;
    }

   public function build()
{
    return $this->subject('Pengesahan Permohonan Benih')
                ->markdown('emails.pengesahan.qr')
                ->attachData(base64_decode($this->pdfContent), 'surat-pengesahan.pdf', [
                    'mime' => 'application/pdf',
                ]);
}
}
