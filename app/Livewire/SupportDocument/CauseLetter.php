<?php

namespace App\Livewire\SupportDocument;

use App\Models\Vessel;
use Livewire\Component;
use Livewire\WithPagination;

class CauseLetter extends Component
{
    use WithPagination;

    public function render()
    {
        $vessels = Vessel::where('is_active', 1)->paginate(10);

        return view('livewire.support-document.cause-letter', [
            'vessels' => $vessels
        ]);
    }
}
