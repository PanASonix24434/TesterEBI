<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselPemantauan;
use App\Models\MPPI_Vessel\MppiVesselMesyuaratLog;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class laporan50PembinaanVeselController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Mesyuarat 50% Pembinaan Vesel')
            ->where('sequence_no', '111')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pegawai.9_laporan50.index', compact('applications'));
    }

    public function create($id)
    {
        // dd($id);

        $applications = MppiVesselApplication::where('id', $id)->first();

        // dd($applications);
        return view('app.mppiVessel.BDN.pegawai.9_laporan50.create', compact('applications'));
    }
    public function submit(Request $request, $id)
    {

        $authUserId = Auth::id();

        $application = MppiVesselApplication::findOrFail($id);

        $userID = $application->user_id;

        
        $validated = $request->validate([
            'engine_brand' => 'required',
            'engine_model' => 'required',
            'horsepower' => 'required',
            'engine_no' => 'required',
            'has_turbo' => 'required',
            'engine_pev' => 'required',
            'engine_pev_no' => 'nullable|required_if:engine_pev,1',

            'vessel_picture_1_path' => 'required|file|mimes:jpg,jpeg,png|max:20480',
            'vessel_picture_2_path'  => 'required|file|mimes:jpg,jpeg,png|max:20480',
            'vessel_picture_3_path' => 'required|file|mimes:jpg,jpeg,png|max:20480',

            'engine_pic_path' => 'required|file|mimes:jpg,jpeg,png|max:20480',
            'engine_no_pic_path' => 'required|file|mimes:jpg,jpeg,png|max:20480',
            'engine_pev_no_pic_path' => 'nullable|required_if:engine_pev,1|file|mimes:jpg,jpeg,png|max:20480',
            'engine_turbo_pic_path' => 'nullable|required_if:has_turbo,1|file|mimes:jpg,jpeg,png|max:20480',
            'engine_generator_pic_path' => 'required|file|mimes:jpg,jpeg,png|max:20480',
        ]);

        // dd($request->all());

        $files = [
        'vessel_picture_1_path' => 'vessel_picture_1_path',
        'vessel_picture_2_path' => 'vessel_picture_2_path',
        'vessel_picture_3_path' => 'vessel_picture_3_path',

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

    $pemantauan = MppiVesselPemantauan::create([
        'application_id' => $application->id,
        'user_id' => $userID,
        'engine_brand' => $request->input('engine_brand'),
        'engine_model' => $request->input('engine_model'),
        'horsepower' => $request->input('horsepower'),
        'engine_no' => $request->input('engine_no'),
        'has_turbo' => $request->input('has_turbo'),
        'engine_pev' => $request->input('engine_pev'),
        'engine_pev_no' => $request->input('engine_pev_no'),
        'vessel_picture_1_path' => $filePaths['vessel_picture_1_path'],
        'vessel_picture_2_path' => $filePaths['vessel_picture_2_path'],
        'vessel_picture_3_path' => $filePaths['vessel_picture_3_path'],
        'engine_pic_path' => $filePaths['engine_pic_path'],
        'engine_no_pic_path' => $filePaths['engine_no_pic_path'],
        'engine_pev_no_pic_path' => $filePaths['engine_pev_no_pic_path'],
        'engine_turbo_pic_path' => $filePaths['engine_turbo_pic_path'],
        'engine_generator_pic_path' => $filePaths['engine_generator_pic_path'],

        'created_by' => $authUserId,
        'updated_by' => $authUserId
    ]);

    // dd($filePaths);

    $application->sequence_no++;
        $application->status = 'Pengisian Minute Mesyuarat 50% Pembinaan Vessel';
        $application->save();

    return redirect()->route('vessel-application-bic.50-vessel-construction-report.index')->with('success', 'Permohonan berjaya dihantar!');


    }
}   