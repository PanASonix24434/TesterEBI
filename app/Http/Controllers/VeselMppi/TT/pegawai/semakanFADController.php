<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselExtraFile;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class semakanFADController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '101')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('is_complete', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.1_semakanDokumen.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->orderBy('created_at', 'desc')->first();

        $vessels = Vessel::where('id', $application->vessel_id)->first();

        // Get existing extra files for this application
        $extraFiles = ZonABVesselExtraFile::where('application_id', $id)->get();

        return view('app.VeselMppi.TT.pegawai.1_semakanDokumen.create1', compact('application', 'vessels', 'log', 'extraFiles'));
    }
    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
            'additional_files' => 'nullable|array',
            'additional_files.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:16384',
            'additional_files.*.name' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $log = ZonABVesselLog::updateOrCreate(
                [
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 0, // Only one draft per user per application
                ],
                [
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'sequence_no' => '101',
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]
            );

            // Handle additional files for draft
            if ($request->hasFile('additional_files')) {
                foreach ($request->file('additional_files') as $index => $fileData) {
                    if (isset($fileData['file']) && $fileData['file']->isValid()) {
                        $filePath = $fileData['file']->store('additional_files', 'public');
                        $fileName = $fileData['name'] ?? $fileData['file']->getClientOriginalName();
                        
                        ZonABVesselExtraFile::create([
                            'application_id' => $application->id,
                            'file_path' => $filePath,
                            'file_name' => $fileName,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('ppv-mppi-tt.form-review.index')->with('success', 'Draf berjaya disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving draft: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menyimpan draf. Sila cuba lagi.')->withInput();
        }
    }
    
    public function submit(Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
            'additional_files' => 'nullable|array',
            'additional_files.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:16384',
            'additional_files.*.name' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $log = ZonABVesselLog::where([
                'application_id' => $application->id,
                'is_active' => 0,
            ])->first();
            
            if ($log) {
                $log->update([
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'remarks' => $validated['ulasan'],
                    'is_active' => 1,
                    'created_at' => now(),
                ]);
            } else {
                $log = ZonABVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 1,
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            }

            // Handle additional files
            if ($request->hasFile('additional_files')) {
                foreach ($request->file('additional_files') as $index => $fileData) {
                    if (isset($fileData['file']) && $fileData['file']->isValid()) {
                        $filePath = $fileData['file']->store('additional_files', 'public');
                        $fileName = $fileData['name'] ?? $fileData['file']->getClientOriginalName();
                        
                        ZonABVesselExtraFile::create([
                            'application_id' => $application->id,
                            'file_path' => $filePath,
                            'file_name' => $fileName,
                        ]);
                    }
                }
            }

            if ($validated['review_status'] == '1') {
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '102')->where('type', 'PPV05B')->first()->id,
                    'updated_at' => now(),
                    'is_complete' => 1,
                    'sequence_no' => '102',
                    'status' => 'Semakan Berjaya',
                ]);
            } else {
                $application->update([
                    // Do NOT update application_status_id
                    'updated_at' => now(),
                    'is_complete' => 0,
                    'status' => 'Tidak Lengkap',
                ]);
            }

            DB::commit();
            return redirect()->route('ppv-mppi-tt.form-review.index')->with('success', 'Semakan berjaya disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting review: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar semakan. Sila cuba lagi.')->withInput();
        }
    }
}






