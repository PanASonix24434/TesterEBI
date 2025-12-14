<?php

namespace App\Livewire\SupportDocument\FastCertificate;

use App\Models\SupportDocument\Course;
use App\Models\SupportDocument\CourseParticipant;
use Exception;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class CourseList extends Component
{
    use WithPagination;

    public $courseYear;
    public $courseSeries;

    protected $listeners = ['refreshTable' => '$refresh'];

    public function render()
    {
        $courseParticipants = CourseParticipant::when($this->courseYear != null, function ($query) {
            return $query->whereYear('course_date', $this->courseYear);
        })
            ->when($this->courseSeries != null, function ($query) {
                return $query->where('cert_no', $this->courseSeries);
            })
            ->paginate(10);

        return view('livewire.support-document.fast-certificate.course-list', [
            'courseParticipants' => $courseParticipants
        ]);
    }

    public function approve($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $participant = CourseParticipant::find($id);

                $participant->is_verified = true;
                $participant->save();
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }

    public function reject($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $participant = CourseParticipant::find($id);

                $participant->delete();
            });
        } catch (Exception $e) {
            info($e->getMessage());
        }
    }
}
