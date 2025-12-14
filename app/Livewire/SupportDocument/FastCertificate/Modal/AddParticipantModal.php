<?php

namespace App\Livewire\SupportDocument\FastCertificate\Modal;

use App\Models\SupportDocument\CourseParticipant;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class AddParticipantModal extends Component
{
    public $name;
    public $identificationNo;
    public $certNo;
    public $courseLocation;
    public $courseDate;

    public function render()
    {
        return view('livewire.support-document.fast-certificate.modal.add-participant-modal');
    }

    public function submit()
    {
        try {
            DB::transaction(function () {
                CourseParticipant::create([
                    "name" => $this->name,
                    "identification_no" => $this->identificationNo,
                    "cert_no" => $this->certNo,
                    "course_location" => $this->courseLocation,
                    "course_date" => $this->courseDate
                ]);

                $this->reset();

                $this->dispatch('close-modal');
                $this->dispatch('refreshTable');
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
