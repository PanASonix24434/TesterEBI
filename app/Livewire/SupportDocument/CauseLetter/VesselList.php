<?php

namespace App\Livewire\SupportDocument\CauseLetter;

use Exception;
use App\Models\Vessel;
use Livewire\Component;
use Livewire\WithPagination;

class VesselList extends Component
{
    use WithPagination;

    public $noLesen;
    public $nama;
    public $noKp;

    public function render()
    {
        $vessels = Vessel::with(['pemilikan'])
            ->when($this->noLesen != null, function ($query) {
                return $query->where('no_pendaftaran', 'like', '%' . $this->noLesen . '%');
            })
            ->when($this->nama != null, function ($query) {
                return $query->whereHas('pemilikan', function ($query) {
                    $query->where('nama_pemilik', 'like', '%' . $this->nama . '%');
                });
            })
            ->when($this->noKp != null, function ($query) {
                return $query->whereHas('pemilikan', function ($query) {
                    $query->where('no_ic_atau_syarikat', 'like', '%' . $this->noKp . '%');
                });
            })
            ->paginate(10);

        return view('livewire.support-document.cause-letter.vessel-list', [
            'vessels' => $vessels
        ]);
    }

    public function jawapan(Vessel $vessel, $source)
    {
        try {
            $this->redirectRoute('supportDocument.causeLetter.show', ['id' => $vessel->id, 'source' => $source]);
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
