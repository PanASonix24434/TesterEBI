<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class permohonanController extends Controller
{

public function index()
    {
        $mppiBdnCodeId = CodeMaster::where('code', 'MPPI-BDN')->value('id');
        if (is_null($mppiBdnCodeId)) {
            $applications = MppiVesselApplication::whereRaw('0 = 1')->paginate(10);
            $statuses = collect();
            return view('app.mppiVessel.BDN.pemohon.1_permohonan.index', compact('applications', 'statuses'));
        }
        $applicationsQuery = MppiVesselApplication::with(['user'])
            ->where('application_type_id', $mppiBdnCodeId)
            ->orderBy('created_at', 'desc');
        $applications = $applicationsQuery->paginate(10);
        $statuses = MppiVesselApplication::where('application_type_id', $mppiBdnCodeId)
                                      ->select('status')
                                      ->distinct()
                                      ->pluck('status');
        return view('app.mppiVessel.BDN.pemohon.1_permohonan.index', compact('applications', 'statuses'));
    }

public function create()
    {
        $user = Auth::user();
        $authUserId = Auth::id();
        $profileUser = ProfileUsers::where('user_id', $authUserId)->first();
        $vessels = $profileUser->vessels;
        $managedVessels = $profileUser->managedVessels;
        $limbungan = [
            (object)['value' => 'Rembau', 'label' => 'Rembau'],
            (object)['value' => 'Putrajaya', 'label' => 'Putrajaya'],
        ];
        return view('app.mppiVessel.BDN.pemohon.1_permohonan.create', compact(
            'user',
            'vessels',
            'limbungan',
            'managedVessels',
        ));
    }

public function store(Request $request)
    {
        $user = Auth::user();
        $authUserId = Auth::id();
        $profileUser = ProfileUsers::where('user_id', $authUserId)->first();
        $validated = $request->validate([
            'geran_vesel_file'      => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_jual_beli_file'  => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_kelulusan_file'  => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'vessel_id'             => 'required|exists:vessels,id',
            'kelulusan_no'          => 'required',
        ]);
        $selectedVessel = Vessel::find($validated['vessel_id']);
        if (!$selectedVessel) {
            return redirect()->back()->with('error', 'Vesel yang dipilih tidak sah.');
        }
        $files = [
            'general_arrangement_path'       => 'geran_vesel_file',
            'appointment_shipyard_letter_path' => 'surat_jual_beli_file',
            'ship_surveyor_path'             => 'surat_kelulusan_file',
        ];
        $filePaths = [];
        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = null;
            }
        }
        $applicationTypeId = CodeMaster::where('code', 'MPPI-BDN')->first()->id;
        $applicationStatusId = CodeMaster::where('code', '101')->where('type', 'MPPI-BDN')->value('id');
        $application = MppiVesselApplication::create([
            'user_id'                    => $authUserId,
            'application_type_id'        => $applicationTypeId,
            'application_status_id'      => $applicationStatusId,
            'ref_no'                     => "PRK.ML.{$selectedVessel->no_pendaftaran}",
            'vessel_id'                  => $validated['vessel_id'],
            'approval_no'                => $selectedVessel->approval_no,
            'created_by'                 => $authUserId,
            'updated_by'                 => $authUserId,
            'sequence_no'                => 101,
            'status'                     => 'Dalam Proses',
            'general_arrangement_path'       => $filePaths['general_arrangement_path'],
            'appointment_shipyard_letter_path' => $filePaths['appointment_shipyard_letter_path'],
            'ship_surveyor_path'             => $filePaths['ship_surveyor_path'],
            'is_appeal'                 => false,
            'is_approved'               => false,
            'is_active'                 => true,
        ]);
        return redirect()->route('mppi-vessel-application-bdn.form.index')->with('success', 'Permohonan berjaya dihantar!');
    }
}
