<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PindahMilikNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $messageType;
    public $additionalData;

    /**
     * Create a new message instance.
     *
     * @param object $application
     * @param string $messageType
     * @param array $additionalData
     */
    public function __construct($application, $messageType, $additionalData = [])
    {
        $this->application = $application;
        $this->messageType = $messageType;
        $this->additionalData = $additionalData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->getSubject();

        return $this->subject($subject)
            ->view('emails.pindah_milik')
            ->with([
                'application' => $this->application,
                'messageType' => $this->messageType,
                'additionalData' => $this->additionalData,
            ]);
    }

    /**
     * Get email subject based on message type
     *
     * @return string
     */
    private function getSubject()
    {
        $subjects = [
            'application_received' => 'Permohonan Pindah Milik Diterima',
            'application_approved' => 'Permohonan Pindah Milik Diluluskan',
            'application_rejected' => 'Permohonan Pindah Milik Ditolak',
            'document_issue' => 'Dokumen Permohonan Pindah Milik Perlu Dikemaskini',
            'inspection_scheduled' => 'Pemeriksaan LPI Telah Dijadualkan',
            'inspection_completed' => 'Pemeriksaan LPI Telah Selesai',
            'fault_detected' => 'Kesilapan Dikesan - Tindakan Diperlukan',
            'atf_required' => 'Permohonan Memerlukan Authorization To Fish (ATF)',
            'hebahan_published' => 'Hebahan Awam Telah Diterbitkan',
            'payment_required' => 'Pembayaran Diperlukan',
            'payment_confirmed' => 'Pembayaran Telah Disahkan',
            'license_ready' => 'Lesen Pindah Milik Sedia Untuk Diambil',
        ];

        return $subjects[$this->messageType] ?? 'Notifikasi Permohonan Pindah Milik';
    }
}
