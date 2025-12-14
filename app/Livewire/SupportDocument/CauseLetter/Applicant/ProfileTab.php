<?php

namespace App\Livewire\SupportDocument\CauseLetter\Applicant;

use App\Models\Vessel;
use Livewire\Component;
use App\Models\SupportDocument\CauseLetter;

class ProfileTab extends Component
{
    public CauseLetter $causeLetter;

    public function mount(CauseLetter $causeLetter)
    {
        $this->causeLetter = $causeLetter;
    }

    public function render()
    {
        $vessel = Vessel::with(['pemilikan', 'merits', 'enjin', 'equipments'])
            ->find($this->causeLetter->vessel_id);

        return view('livewire.support-document.cause-letter.applicant.profile-tab', [
            'vessel' => $vessel
        ]);
    }
}
