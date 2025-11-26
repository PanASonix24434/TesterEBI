<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\permohonan_04a as Application;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a as Kickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;

use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;

class TarikhMesyuaratKickoff04AController extends Controller
{


    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '103')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m2s1_entry.index', compact('reviews'));
    }

    public function date_kickoff($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $today = date('Y-m-d');

        return view('app.application.PP_PPV_04_A.tarikhmesyuarat_kickoff', compact('application', 'today','logs'));
    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'inspection_date_new' => 'required|date|after_or_equal:today',
            'inspection_time_new' => 'required|date_format:H:i',
            'inspection_location' => 'required|string|max:255',
            'declaration' => 'accepted',
        ]);

        $kickoff = ppv04aVesselKickoff::create([
            'application_id' => $application->id,
            'application_type_id' => $application->application_type_id,
            'type_meeting' => 'Kick-off Pembinaan',
            'suggested_date' => $validated['inspection_date_new'],
            'meeting_time' => $validated['inspection_time_new'],
            'meeting_place' => $validated['inspection_location'],
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        // Resolve next status id safely; handle missing CodeMaster row
        $nextStatusId = CodeMaster::where('code', '104')
            ->where('type', 'ppv04a-BDN')
            ->value('id');

        $updateData = [
            'sequence_no' => '104',
            'status' => 'Tarikh Diterima',
            'updated_at' => now(),
        ];
        if (!is_null($nextStatusId)) {
            $updateData['application_status_id'] = $nextStatusId;
        }

        $application->update($updateData);

        // return redirect()->route('permohonan-vesel.tarikh-kickoff-entry.index')->with('success', 'Tarikh mesyuarat kick-off pembinaan vesel Ikan Zon C berjaya dihantar.');
        return redirect()->route('permohonan-vesel.permohonan.index')->with('success', 'Tarikh mesyuarat kick-off pembinaan vesel Ikan Zon C berjaya dihantar.');
    }

    // Added to match routes expecting 'store' and using UUID from the form
    public function store(Request $request)
    {
        $uuid = $request->input('uuid');
        if (!$uuid) {
            return back()->withErrors(['msg' => 'Ralat: UUID permohonan tidak dihantar.'])->withInput();
        }

        // In ppv04aVesselApplication, the primary key is 'id' (UUID string)
        $application = ppv04aVesselApplication::find($uuid);
        if (!$application) {
            return back()->withErrors(['msg' => 'Ralat: Permohonan tidak dijumpai untuk ID/UUID diberikan.'])->withInput();
        }

        // Delegate to existing logic which expects numeric id
        return $this->submit($request, $application->id);
    }
}

//     // Keep consistent with your previous steps
//     private const APP_TYPE_CODE    = 'ZONC-BDN';
//     private const CURRENT_SEQUENCE = '103'; // items ready to propose kickoff
//     private const NEXT_SEQUENCE    = '104'; // after kickoff date submitted

//     public function index()
//     {
//         // Resolve application_type_id from CodeMaster
//         $appTypeId = $this->codeId(self::APP_TYPE_CODE, 'APPLICATION_TYPE');

//         if (is_null($appTypeId)) {
//             Log::error("Code '".self::APP_TYPE_CODE."' not found in CodeMaster. Cannot filter applications.");
//             $reviews = permohonan_04a::whereRaw('0=1')->paginate(10);
//             return view('app.application.PP_PPV_04_A.m2s1_entry.index', compact('reviews'));
//         }

//         // Miza-style: eager loading + chain filters before paginate
//         $reviews = permohonan_04a::with(['user','vessel'])
//             ->where('application_type_id', $appTypeId)
//             ->where('sequence_no', self::CURRENT_SEQUENCE)
//             ->orderBy('created_at', 'desc')
//             ->paginate(10);

//         return view('app.application.PP_PPV_04_A.m2s1_entry.index', compact('reviews'));
//     }

//     // Show form by UUID (route: tarikh-kickoff.date_kickoff)
//     public function date_kickoff(string $uuid)
//     {
//         $application = permohonan_04a::with(['user','vessel'])->where('uuid', $uuid)->firstOrFail();
//         $today = date('Y-m-d');
//         return view('app.application.PP_PPV_04_A.tarikhmesyuarat_kickoff', compact('application', 'today'));
//     }

//     // Alias edit -> same as date_kickoff for consistency with routes
//     public function edit(string $uuid)
//     {
//         return $this->date_kickoff($uuid);
//     }

//     // Store via POST (route: tarikh-kickoff.submit)
//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'uuid'         => 'required|string',
//             'meeting_date' => 'required|date',
//             'meeting_time' => 'required|date_format:H:i',
//         ]);

//         $application = permohonan_04a::where('uuid', $validated['uuid'])->firstOrFail();

//         DB::beginTransaction();
//         try {
//             // Create kickoff row (your table)
//             mesyuarat_kickoff_04a::create([
//                 'application_id'      => $application->id,
//                 'application_type_id' => $application->application_type_id,
//                 'type_meeting'        => 'Kick-off Pembinaan',
//                 'suggested_date'      => $validated['meeting_date'],
//                 'meeting_time'        => $validated['meeting_time'],
//                 'created_by'          => Auth::id(),
//                 'updated_by'          => Auth::id(),
//             ]);

//             // Move application to next sequence/status (Miza-style)
//             $nextStatus = CodeMaster::where('code', '104')
//                             ->where('type', self::APP_TYPE_CODE)
//                             ->value('id');

//             $application->update([
//                 'application_status_id' => $nextStatus ?: $application->application_status_id,
//                 'sequence_no'           => self::NEXT_SEQUENCE,
//                 'status'                => 'Tarikh Diterima',
//                 'updated_at'            => now(),
//             ]);

//             DB::commit();

//             return redirect()->route('tarikh-kickoff.index')
//                 ->with('success', 'Tarikh mesyuarat kick-off berjaya dihantar.');

//         } catch (\Throwable $e) {
//             DB::rollBack();
//             Log::error('Kickoff submit error: '.$e->getMessage());
//             return back()->withErrors(['msg' => 'Ralat semasa menghantar tarikh kickoff.'])->withInput();
//         }
//     }

//     private function codeId(string $code, ?string $type = null): ?int
//     {
//         $q = CodeMaster::query()->where('code', $code);
//         if ($type) $q->where('type', $type);
//         $id = $q->value('id'); // string|null
//         return $id !== null ? (int) $id : null;
//     }

//     // --- Fallback: render the form even when no DB rows exist ---
//     public function preview()
//     {
//         $application = new permohonan_04a();
//         // Provide a dummy id to satisfy existing blade action; not persisted
//         $application->id = 0;
//         $today = date('Y-m-d');

//         return view('app.application.PP_PPV_04_A.tarikhmesyuarat_kickoff', compact('application', 'today'));
//     }

//     // Optional dummy submit to avoid 404 when preview form is submitted
//     public function dummySubmit(Request $request)
//     {
//         return redirect()->route('tarikh-kickoff.entry.index')
//             ->with('info', 'Demo submission received (no data saved).');
//     }
// }


// class TarikhMesyuaratKickoff04AController extends Controller
// {
//     /**
//      * You can tweak these to your module’s actual codes.
//      * Keeping the style identical to Miza's.
//      */
//     private const APP_TYPE_CODE       = 'MPPI-BDN';  // <- change if your module uses a different code
//     private const CURRENT_SEQUENCE    = '103';
//     private const NEXT_SEQUENCE       = '104';
//     private const NEXT_STATUS_CODE    = '104';       // CodeMaster.code for the new status in this flow
//     private const TYPE_LABEL          = 'Kick-off Pembinaan';

//     public function index()
//     {
//         // 1) Resolve application_type_id via CodeMaster (Miza-style)
//         $appTypeId = CodeMaster::where('code', self::APP_TYPE_CODE)->value('id');

//         if (is_null($appTypeId)) {
//             Log::error("Code '".self::APP_TYPE_CODE."' not found in CodeMaster. Cannot filter applications.");
//             // Return empty paginator to keep the view happy (Miza robustness)
//             $reviews = Application::whereRaw('0 = 1')->paginate(10);
//             return view('app.application.PP_PPV_04_A.m2s1_entry.index', compact('reviews'));
//         }

//         // 2) Main query (Miza-style: eager loads + chain filters before paginate)
//         $reviews = Application::with([
//                 'user',            // requires relationship on Application
//                 'vessel',          // requires relationship on Application
//                 'applicationStatus'// requires relationship mapping to CodeMaster (status)
//             ])
//             ->where('application_type_id', $appTypeId)
//             ->where('sequence_no', self::CURRENT_SEQUENCE)
//             ->orderBy('created_at', 'desc')
//             ->paginate(10);

//         return view('app.application.PP_PPV_04_A.m2s1_entry.index', compact('reviews'));
//     }

//     public function create($id)
//     {
//         // Follow Miza: use numeric id here (not uuid) to keep usage consistent in routes/blades
//         $application = Application::with(['user','vessel'])->findOrFail($id);
//         $today = date('Y-m-d');

//         return view('app.application.PP_PPV_04_A.tarikhmesyuarat_kickoff', compact('application', 'today'));
//     }

//     public function submit(Request $request, $id)
//     {
//         $application = Application::findOrFail($id);

//         $validated = $request->validate([
//             'meeting_date' => 'required|date',
//             'meeting_time' => 'required|date_format:H:i',
//         ]);

//         // Create kickoff row (Miza-style)
//         Kickoff::create([
//             // If your table uses 'application_id' + 'application_type_id', mirror Miza; else map accordingly.
//             'application_id'      => $application->id,
//             'application_type_id' => $application->application_type_id,
//             'type_meeting'        => self::TYPE_LABEL,
//             'suggested_date'      => $validated['meeting_date'],
//             'meeting_time'        => $validated['meeting_time'],
//             'created_by'          => Auth::id(),
//             'updated_by'          => Auth::id(),
//         ]);

//         // Update application status & sequence (Miza-style, via CodeMaster)
//         $nextStatus = CodeMaster::where('code', self::NEXT_STATUS_CODE)
//                         ->where('type', self::APP_TYPE_CODE)
//                         ->first();

//         $application->update([
//             'application_status_id' => optional($nextStatus)->id,
//             'sequence_no'           => self::NEXT_SEQUENCE,
//             'status'                => 'Tarikh Diterima',
//             'updated_at'            => now(),
//         ]);

//         return redirect()
//             ->route('tarikh-kickoff.entry.index')
//             ->with('success', 'Tarikh mesyuarat kick-off pembinaan vesel MPPI berjaya dihantar.');
//     }
// }

