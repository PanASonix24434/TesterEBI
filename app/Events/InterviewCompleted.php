<?php

namespace App\Events;

use App\Models\BoatLicenseApplicationInterview;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InterviewCompleted
{
    use Dispatchable, SerializesModels;

    public $interview;

    public function __construct(BoatLicenseApplicationInterview $interview)
    {
        $this->interview = $interview;
    }
}
