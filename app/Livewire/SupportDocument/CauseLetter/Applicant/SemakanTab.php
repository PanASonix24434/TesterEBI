<?php

namespace App\Livewire\SupportDocument\CauseLetter\Applicant;

use Exception;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\SupportDocument\CauseLetter;
use App\Models\SupportDocument\CauseLetterStage;
use App\Models\SupportDocument\CauseLetterWorkflow;
use App\Models\SupportDocument\CauseLetterAttachment;

class SemakanTab extends Component
{
    use WithFileUploads;

    public $checklist;
    public $notes;
    public CauseLetter $causeLetter;
    public $roles;
    public $source;
    public $hasDocument = false;

    public $dokumenJawapan;
    public $dokumenSokongan;

    public function mount(CauseLetter $causeLetter, $roles, $source)
    {
        $this->causeLetter = $causeLetter;
        $this->roles = $roles;
        $this->source = $source;
    }

    public function render()
    {
        return view('livewire.support-document.cause-letter.applicant.semakan-tab');
    }

    public function submit()
    {
        try {

            DB::transaction(function () {

                if ($this->source == 'luar' && array_intersect($this->roles, ['FAD(D)'])) {
                    $pathJawapan = $this->dokumenJawapan->store(path: 'support-document/' . $this->causeLetter->id);

                    CauseLetterAttachment::create([
                        'cause_letter_id' => $this->causeLetter->id,
                        'user_id' => Auth::user()->id,
                        'attachment_path' => $pathJawapan,
                        'attachment_type' => Storage::mimeType($pathJawapan),
                        'file_reason' => 'jawapan'
                    ]);

                    if ($this->dokumenSokongan) {

                        $pathSokongan = $this->dokumenSokongan->store(path: 'support-document/' . $this->causeLetter->id);

                        CauseLetterAttachment::create([
                            'cause_letter_id' => $this->causeLetter->id,
                            'user_id' => Auth::user()->id,
                            'attachment_path' => $pathSokongan,
                            'attachment_type' => Storage::mimeType($pathSokongan),
                            'file_reason' => 'sokongan'
                        ]);
                    }
                }

                $causeLetterWorkflow = CauseLetterWorkflow::where('cause_letter_id', $this->causeLetter->id)
                    ->where('ref_cause_letter_workflow_id', $this->causeLetter->current_workflow_id)
                    ->first();

                // Handle camelCase
                $reason = preg_replace('/(?<!^)([A-Z])/', ' $1', $this->checklist);

                CauseLetterStage::create([
                    'cause_letter_id' => $this->causeLetter->id,
                    'user_id' => Auth::user()->id,
                    'cause_letter_workflow_id' => $causeLetterWorkflow->id,
                    'status' => $reason,
                    'notes' => $this->notes
                ]);

                $nextWorkflow = checkWorkflow($this->causeLetter->next_workflow_id);

                if ($nextWorkflow != null) {
                    $causeLetterWorkflow->status = "complete";
                    $causeLetterWorkflow->save();

                    $this->causeLetter->current_workflow_id = $this->causeLetter->next_workflow_id;
                    $this->causeLetter->next_workflow_id = $nextWorkflow->id;

                    $this->causeLetter->save();
                } else {
                    $this->causeLetter->status = "complete";
                    $this->causeLetter->save();
                }

                $this->js("alert('Semakan Disimpan!')");
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
