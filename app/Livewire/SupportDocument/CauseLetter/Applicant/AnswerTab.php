<?php

namespace App\Livewire\SupportDocument\CauseLetter\Applicant;

use Exception;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportDocument\CauseLetter;
use App\Models\SupportDocument\CauseLetterComments;

class AnswerTab extends Component
{
    public $answer;
    public $isReadonly = false;
    public $vesselId;
    public CauseLetter $causeLetter;

    public function mount(CauseLetter $causeLetter, $source)
    {
        $this->causeLetter = $causeLetter;

        if ($this->causeLetter->comments->count() >= 1) {
            $this->isReadonly = true;
            $this->answer = $this->causeLetter->comments[0]->comments;
        }

        if (Auth::user()) {
            // info(Auth::user()->profile);
        }
    }

    public function render()
    {
        return view('livewire.support-document.cause-letter.applicant.answer-tab');
    }

    public function submit()
    {
        try {
            CauseLetterComments::create([
                'cause_letter_id' => $this->causeLetter->id,
                'user_id' => Auth::user()->id,
                'comments' => $this->answer,
                'status' => 'pending'
            ]);

            $this->js("alert('Jawapan Disimpan!')");
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
