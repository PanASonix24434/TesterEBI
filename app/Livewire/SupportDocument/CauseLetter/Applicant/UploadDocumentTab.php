<?php

namespace App\Livewire\SupportDocument\CauseLetter\Applicant;

use Exception;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\SupportDocument\CauseLetter;
use App\Models\SupportDocument\CauseLetterAttachment;

class UploadDocumentTab extends Component
{
    use WithFileUploads;

    public $supportDocument;
    public $hasDocument = false;
    public CauseLetter $causeLetter;
    public CauseLetterAttachment $causeLetterAttachment;
    public $docStatus = false;
    public $roles;
    public $source;

    public function mount(CauseLetter $causeLetter, $roles, $source)
    {
        $this->causeLetter = $causeLetter;
        $this->roles = $roles;
        $this->source = $source;

        if ($this->causeLetter->attachments->count() >= 1) {
            $this->hasDocument = true;

            $this->causeLetterAttachment = $this->causeLetter->attachments[0];

            if ($this->causeLetterAttachment->status != "pending") {
                $this->docStatus = true;
            }
        }
    }

    public function render()
    {
        $attachments = CauseLetterAttachment::where('cause_letter_id', $this->causeLetter->id)->get();

        return view('livewire.support-document.cause-letter.applicant.upload-document-tab', [
            'attachments' => $attachments
        ]);
    }

    public function submit()
    {
        try {

            DB::transaction(function () {

                $path = $this->supportDocument->store(path: 'support-document/' . $this->causeLetter->id);

                CauseLetterAttachment::create([
                    'cause_letter_id' => $this->causeLetter->id,
                    'user_id' => Auth::user()->id,
                    'attachment_path' => $path,
                    'attachment_type' => Storage::mimeType($path),
                    'file_reason' => 'sokongan'
                ]);

                $this->js("alert('Dokumen Disimpan!')");
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }

    public function download(CauseLetterAttachment $id)
    {
        try {
            return response()->download(
                Storage::path($id->attachment_path),
                'Dokumen ' . Str::headline($id->file_reason)
            );
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }

    public function approve(CauseLetterAttachment $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $id->status = 'approve';

                $id->save();

                $this->js("alert('Dokumen Disahkan!')");
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }

    public function reject(CauseLetterAttachment $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $id->status = 'reject';

                $id->save();

                $this->js("alert('Dokumen Dibatal!')");
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
