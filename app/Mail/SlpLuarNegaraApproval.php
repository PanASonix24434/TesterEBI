<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SlpLuarNegaraApproval extends Mailable
{
	use Queueable, SerializesModels;

	public $data;

	public function __construct($data)
	{
		$this->data = $data;
	}

	public function build()
	{
		$subject = 'KEPUTUSAN PERMOHONAN SLP LUAR NEGARA';
		if (isset($this->data['reference_number']) && $this->data['reference_number']) {
			$subject .= ': ' . $this->data['reference_number'];
		}

		return $this->subject($subject)
			->view('mail.slp_luar_negara_approval')
			->with($this->data);
	}

	public function envelope(): Envelope
	{
		$subject = 'KEPUTUSAN PERMOHONAN SLP LUAR NEGARA';
		if (isset($this->data['reference_number']) && $this->data['reference_number']) {
			$subject .= ': ' . $this->data['reference_number'];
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
