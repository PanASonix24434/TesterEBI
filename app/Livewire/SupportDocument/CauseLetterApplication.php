<?php

namespace App\Livewire\SupportDocument;

use Exception;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CauseLetterApplication extends Component
{
    #[Validate('required')]
    public $ulasanSts;

    public function render()
    {
        return view('livewire.support-document.cause-letter-application');
    }

    public function submit()
    {
        try {
            info($this->ulasanSts);
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
