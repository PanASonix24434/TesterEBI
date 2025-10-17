<?php

namespace App\Http\Controllers\MppiVessel\BDN\old;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselMesyuaratLog;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class laporan100PembinaanVeselController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Permulaan 100% Pembinaan Vesel')
            ->where('sequence_no', '114')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pegawai.11_laporan100.index', compact('applications'));
    }

    public function create($id)
    {

        $applications = MppiVesselApplication::with([
            'user', // Applicant details
            'vessel', // Vessel details
            'applicationStatus', // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        return view('app.mppiVessel.BDN.pegawai.11_laporan100.create',['id'=>$id, 'today' => now()->toDateString()], compact('applications'));
    }

    public function viewPdf($file)
    {
        $path = storage_path('app/public/panduan/' . $file);

        if (!File::exists($path)) {
            abort(404);
        }

        return response()->file($path);
    }   

    public function submit(Request $request, $id)
    {
        $userId = Auth::id();

        $application = MppiVesselApplication::findOrFail($id);

        $userID = $application->user_id;

        // try{
        $validated = $request->validate([

        'date_meeting' => 'nullable',
        'time_meeting' => 'nullable',
        'location' => 'required',
        'base' => 'required',
        'officer_incharge' => 'required',
        'place_incharge' => 'required',

        'udv_length' => 'required',
        'udv_width' => 'required',
        'udv_depth' => 'required',
        'udv_tonnage' => 'required',

        'ugv_a' => 'required',
        'ugv_b' => 'required',
        'ugv_c' => 'required',
        'ugv_d' => 'required',
        'ugv_e' => 'required',
        'ugv_f' => 'required',

        'GA_no' => 'required',
        'GA_date' => 'nullable',

        'engine_brand' => 'required',
        'engine_model' => 'required',
        'horsepower' => 'required',
        'engine_no' => 'required',
        'has_turbo' => 'required',
        'is_brand_new' => 'required',
        'engine_pev' => 'required',
        'engine_pev_no' => 'nullable|required_if:engine_pev,1',
        'fueltank_unit' => 'required',
        'fueltank_capacity' => 'required',
        'generator_hp' => 'required',
        'generator_power' => 'required',

        'vessel_picture_right_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_left_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_front_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_back_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'vessel_picture_overall_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',

        'engine_pic_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'engine_no_pic_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',
        'engine_pev_no_pic_path' => 'nullable|required_if:engine_pev,1|file|mimes:jpg,jpeg,png|max:20480',
        'engine_turbo_pic_path' => 'nullable|required_if:has_turbo,1|file|mimes:jpg,jpeg,png|max:20480',
        'engine_generator_pic_path' => 'nullable|file|mimes:jpg,jpeg,png|max:20480',

        'remarks' => 'required',
        'is_confirm' => 'required',
        ]);

        $files = [
        'vessel_picture_right_path' => 'vessel_picture_right_path',
        'vessel_picture_left_path' => 'vessel_picture_left_path',
        'vessel_picture_front_path' => 'vessel_picture_front_path',
        'vessel_picture_back_path' => 'vessel_picture_back_path',
        'vessel_picture_overall_path' => 'vessel_picture_overall_path',

        'engine_pic_path' => 'engine_pic_path',
        'engine_no_pic_path' => 'engine_no_pic_path',
        'engine_pev_no_pic_path' => 'engine_pev_no_pic_path',
        'engine_turbo_pic_path' => 'engine_turbo_pic_path',
        'engine_generator_pic_path' => 'engine_generator_pic_path',
    ];
    $filePaths = [];

    foreach ($files as $dbField => $formField) {
        if ($request->hasFile($formField)) {
            $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
        } else {
            $filePaths[$dbField] = null;
        }
    }

        $laporan = MppiVesselLaporan::create([
            'user_id' => $userID,
            'application_id' => $id,
            'date_meeting' => $request->input('date_meeting'),
            'time_meeting' => $request->input('time_meeting'),
            'location' => $request->input('location'),
            'base' => $request->input('base'),
            'officer_incharge' => $request->input('officer_incharge'),
            'place_incharge' => $request->input('place_incharge'),
            'udv_length' => $request->input('udv_length'),
            'udv_width' => $request->input('udv_width'),
            'udv_depth' => $request->input('udv_depth'),
            'udv_tonnage' => $request->input('udv_tonnage'),

            'ugv_a' => $request->input('ugv_a'),
            'ugv_b' => $request->input('ugv_b'),
            'ugv_c' => $request->input('ugv_c'),
            'ugv_d' => $request->input('ugv_d'),
            'ugv_e' => $request->input('ugv_e'),
            'ugv_f' => $request->input('ugv_f'),

            'GA_no' => $request->input('GA_no'),
            'GA_date' => $request->input('GA_date'),

            'engine_brand' => $request->input('engine_brand'),
            'engine_model' => $request->input('engine_model'),
            'horsepower' => $request->input('horsepower'),
            'engine_no' => $request->input('engine_no'),
            'has_turbo' => $request->input('has_turbo'),
            'is_brand_new' => $request->input('is_brand_new'),
            'engine_pev' => $request->input('engine_pev'),
            'engine_pev_no' => $request->input('engine_pev_no'),
            'fueltank_unit' => $request->input('fueltank_unit'),
            'fueltank_capacity' => $request->input('fueltank_capacity'),
            'generator_hp' => $request->input('generator_hp'),
            'generator_power' => $request->input('generator_power'),

            'vessel_picture_right_path' => $filePaths['vessel_picture_right_path'],
            'vessel_picture_left_path' => $filePaths['vessel_picture_left_path'],
            'vessel_picture_front_path' => $filePaths['vessel_picture_front_path'],
            'vessel_picture_back_path' =>$filePaths['vessel_picture_back_path'],
            'vessel_picture_overall_path' => $filePaths['vessel_picture_overall_path'],

            'engine_pic_path' => $filePaths['engine_pic_path'],
            'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
            'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
            'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],
            'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],

            'remarks' => $request->input('remarks'),
            'is_confirm' => $request->input('is_confirm'),

            'created_by' => $userId,

        ]);

        $application->sequence_no++;
        $application->status = 'Pengisian Laporan Mesyuarat 100% Pembinaan Vesel';
        $application->save();
//     dd($request->all());
// } catch (\Illuminate\Validation\ValidationException $e) {
//     dd($e->errors());
// }

        return redirect()->route('vessel-application-bic.100-vessel-construction-report.index')->with('success', 'Pengesahan berjaya disimpan.');

    }
}
