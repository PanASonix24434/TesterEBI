<?php

namespace App\Livewire\SupportDocument\CauseLetter\Applicant;

use App\Models\SupportDocument\CauseLetter;
use App\Models\Vessel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Index extends Component
{
    public $vesselId;
    public $source;

    public function mount(Vessel $id, $source)
    {
        $this->source = $source;
        $this->vesselId = $id->id;
    }

    public function render()
    {
        $roles = Auth::user()->roles->pluck('name')->toArray();

        $causeLetter = CauseLetter::where('vessel_id', $this->vesselId)
            ->where('cause_letter_year', Carbon::now()->format('Y'))
            ->first();

        return view('livewire.support-document.cause-letter.applicant.index', [
            'causeLetter' => $causeLetter,
            'roles' => $roles
        ]);
    }
}
