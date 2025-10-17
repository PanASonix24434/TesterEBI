<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class PengesahanKebunMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $permohonan;
    public $pengesahan;

    public function __construct($permohonan, $pengesahan)
    {
        $this->permohonan = $permohonan;
        $this->pengesahan = $pengesahan;
    }

    public function build()
    {
        $pdf = PDF::loadView('pdf.surat_pemindahan', [
            'permohonan' => $this->permohonan,
            'pengesahan' => $this->pengesahan,
        ])->setPaper('a4', 'portrait');

        return $this->subject('Surat Pengesahan Kebun')
            ->markdown('mail.surat_pengesahan_kebun')
            ->attachData($pdf->output(), 'Surat_Pemindahan.pdf', [
                'mime' => 'application/pdf',
            ])
            ->with([
                'permohonan' => $this->permohonan,
                'pengesahan' => $this->pengesahan,
            ]);
    }
}