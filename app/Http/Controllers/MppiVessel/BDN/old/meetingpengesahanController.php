<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class meetingpengesahanController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Kickoff Meeting')
            ->where('sequence_no', '104')
            ->get();

        return view('app.mppiVessel.BDN.pegawai.3_sahMeeting.index', compact('applications'));
    }
    public function create($id)
    {

            // Find by application_id
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

        $suggested_date = $kickoff ? $kickoff->suggested_date : null;

        $applications = MppiVesselApplication::with([
            'user', // Applicant details
            'vessel', // Vessel details
            'applicationStatus', // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        return view('app.mppiVessel.BDN.pegawai.3_sahMeeting.create', [
            'id' => $id,
            'meeting_date' => $suggested_date,
            'today' => now()->toDateString(),
            'applications' => $applications
        ]);
    }
    public function submit(Request $request, $id)
    {
        // Base rules
        $rules = [
            'persetujuan' => 'required|in:ya,tidak',
        ];

        // Only require and validate new date if "Tidak" is selected
        if ($request->input('persetujuan') === 'tidak') {
            $rules['tarikh_baru'] = [
                'required',
                'date',
                'after:today', // Or use 'after_or_equal:today' if today is allowed
                // You can add a max limit, e.g. 30 days: 
                // 'before_or_equal:'.now()->addDays(30)->toDateString(),
            ];
        }

        $validated = $request->validate($rules);

        
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

        $kickoff->new_date = $request->input('tarikh_baru');
        $kickoff->updated_by = auth()->id();
        $kickoff->application_type = 'BDN';
        $kickoff->type_meeting = 'kickoff';
        $kickoff->save();
    

        // Continue workflow update
        $application = MppiVesselApplication::find($id);
        $application->sequence_no++;
        $application->status = 'Tarikh Kickoff Disahkan';
        $application->save();

        return redirect()
            ->route('vessel-application-bic.confirm-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');
    }
}