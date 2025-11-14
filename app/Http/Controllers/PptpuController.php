<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pptpu;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\User;
use App\Models\ApplicationChangeVesselToolPayment;
use App\Models\ApplicationChangeVesselToolPaymentAtf;
use App\Models\ApplicationChangeVesselToolApprovalLog;
use App\Models\SsdLamaBaru;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Mail\ApplicationStatusMail;
use App\Mail\AtfStatusMail;
use App\Mail\ApplicationNoPinMail;
use Illuminate\Support\Facades\Mail;


class PptpuController extends Controller
{
    function pptpu()
    {
        $info = $this->vesselInfo();

        return view('app.pptpu.form', [
            'vessels' => $info['vessels'],
            'tools' => $info['tools']
        ]);
    }

    function getVesselTools(Request $request)
    // function getVesselTools($vessel_id)
    {
          $vessel_id = $request->query('id');
          
        return $this->vesselTools($vessel_id);
    }

    function store(Request $request)
    {
        return $this->processApplication($request);
    }

    public function destroy(Request $request)
    {
        $pptpu = Pptpu::findOrFail($request->id);
        if ($pptpu) {

            $pptpu->deleted_by = auth()->id();
            $pptpu->save();
            $pptpu->delete(); // Soft delete

            // Redirect to pptpu_list after successful deletion
            return response()->json([
                'status' => 'success',
                'message' => 'Pembatalan Permohonan PPTPU berjaya.'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Pembatalan Permohonan PPTPU tidak berjaya.'
            ], 500);
        }
    }

    public function update(Request $request)
    {
        $pptpu = Pptpu::find($request['permohonan_id']);

        if($request['simpan']) {
            if ($pptpu) {
                $pptpu->update([
                    'peralatan_ditukar' => $request->input('peralatan_ditukar'),
                    'alasan_tukar' => $request->input('alasan_tukar'),
                    'perakuan_permohonan' => $request->input('perakuan_permohonan'),
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Kemaskini Permohonan PPTPU berjaya.',
                    'data' => $pptpu
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kemaskini Permohonan PPTPU tidak berjaya.'
                ], 500);
            }
        }
        
        else if($request['hantar']) {
            if ($pptpu) {
                $pptpu->update([
                    'peralatan_ditukar' => $request->input('peralatan_ditukar'),
                    'alasan_tukar' => $request->input('alasan_tukar'),
                    'perakuan_permohonan' => $request->input('perakuan_permohonan'),
                    'status_permohonan' => 1, // status permohonan = 1,
                    'pegawai_semakan' => 1 // FA_D
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Kemaskini dan Hantar Permohonan PPTPU berjaya.',
                    'data' => $pptpu
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kemaskini dan Hantar Permohonan PPTPU tidak berjaya.'
                ], 500);
            }
        }

        else {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiada Data Ditemui.'
            ], 500);
        }
    }    

    function pptpu_list(Request $request)
    {
        
        if(isset($request['no_pendaftaran_vesel']) && isset($request['status_permohonan'])) {

            $no_pendaftaran_vesel = $request['no_pendaftaran_vesel'];

            $vessel_id = Vessel::where('no_pendaftaran', $no_pendaftaran_vesel)
                ->where('user_id', auth()->id())
                ->value('id');

            if($request['status_permohonan'] == 6){
                $applications = DB::table('application_change_vessel_tool')
                ->where('user_id', auth()->id())
                ->where('no_pendaftaran_vesel', '=', $vessel_id)
                ->where('deleted_at', null)
                ->get();
            }
            else {
                $applications = DB::table('application_change_vessel_tool')
                ->where('user_id', auth()->id())
                ->where('no_pendaftaran_vesel', '=', $vessel_id)
                ->where('status_permohonan', '=', $request['status_permohonan'])
                ->where('deleted_at', null)
                ->get();
            }
                
        }
        else {
            // 1. Get base applications
            $applications = DB::table('application_change_vessel_tool')
                ->where('user_id', auth()->id())
                ->where('deleted_at', null)
                ->get();

        }
       
        // 2. Get related users, vessels, and code_masters
        $userIds   = $applications->pluck('user_id')->unique()->filter();
        $vesselIds = $applications->pluck('no_pendaftaran_vesel')->unique()->filter();
        $toolIds   = $applications->pluck('peralatan_ditukar')->unique()->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->select('id', 'name')
            ->get()
            ->pluck('name', 'id'); // [id => name]



        $vessels = DB::table('vessels')
            ->whereIn('id', $vesselIds)
            ->get()
            ->keyBy('id'); // full vessel row

        $tools = DB::table('code_masters')
            ->whereIn('id', $toolIds)
            ->pluck('name', 'id');

        // 3. Merge manually in PHP
        $results = $applications->map(function ($app) use ($users, $vessels, $tools) {
            $vessel = $vessels->get($app->no_pendaftaran_vesel);

            return [
                'id'                    => $app->id,
                'user_id'               => $app->user_id,
                'user_name'             => $users[$app->user_id] ?? null,
                'no_pendaftaran_vesel'  => $app->no_pendaftaran_vesel,
                'vessel_no'             => $vessel->no_pendaftaran ?? null,
                'zon'                   => $vessel->zon ?? null,
                'peralatan_utama_name'  => $vessel ? DB::table('code_masters')->where('id', $vessel->peralatan_utama)->value('name') : null,
                'peralatan_name'        => $tools[$app->peralatan_ditukar] ?? null,
                'peralatan_asal'        => $app->peralatan_asal,
                'jenis_peralatan'       => $app->jenis_peralatan,
                'created_at'            => $app->created_at,
                'status_permohonan'     => $app->status_permohonan,
                'tarikh_kelulusan'      => $app->approval_at,
                'tarikh_rayuan'         => $app->rayuan_at,
                'pegawai_semakan'       => $app->pegawai_semakan,
                'status_semakan_pegawai' => $app->status_semakan_pegawai,
                'no_rujukan'            => $app->no_rujukan,
                // add other fields from $app as needed
            ];
        });

        // Convert to array if needed
        $resultsArray = $results->toArray();

        return view('app.pptpu.list', [
            'applications' => $resultsArray
        ]);
    }

    function getApprovalList()
    {
        
        //get roles
        if(auth()->user()->hasRole('FA (D)')) {
            $idPegawai = 1;
        }
        if(auth()->user()->hasRole('KDP')) {
            $idPegawai = 2;
        }
        if(auth()->user()->hasRole('PPW')) {
            $idPegawai = 3;
        }
        if(auth()->user()->hasRole('FA (N)')) {
            $idPegawai = 4;
        }
        if(auth()->user()->hasRole('KC (N)')) {
            $idPegawai = 5;
        }
        if(auth()->user()->hasRole('PPN')) {
            $idPegawai = 6;
        }
        if(auth()->user()->hasRole('JPLS')) {
            $idPegawai = 6;
        }
        if(auth()->user()->hasRole('PL (HQ)')) {
            $idPegawai = 8;
        }
        if(auth()->user()->hasRole('PPPLD (HQ)')) {
            $idPegawai = 8;
        }
        if(auth()->user()->hasRole('PT (HQ)')) {
            $idPegawai = 8;
        }
        if(auth()->user()->hasRole('KCPL (HQ)')) {
            $idPegawai = 9;
        }
        if(auth()->user()->hasRole('PLD (HQ)')) {
            $idPegawai = 9;
        }
        if(auth()->user()->hasRole('KC PT (HQ)')) {
            $idPegawai = 9;
        }
        if(auth()->user()->hasRole('PKBSPT')) {
            $idPegawai = 14;
        }
        if(auth()->user()->hasRole('KP')) {
            $idPegawai = 15;
        }


        $applications = DB::table('application_change_vessel_tool')
            ->whereNull('deleted_at')
            ->where('pegawai_semakan', $idPegawai)
            ->get();

        // 2. Get related users, vessels, and code_masters
        $userIds   = $applications->pluck('user_id')->unique()->filter();
        $vesselIds = $applications->pluck('no_pendaftaran_vesel')->unique()->filter();
        $toolIds   = $applications->pluck('peralatan_ditukar')->unique()->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id'); // [id => name]

        $vessels = DB::table('vessels')
            ->whereIn('id', $vesselIds)
            ->get()
            ->keyBy('id'); // full vessel row

        $tools = DB::table('code_masters')
            ->whereIn('id', $toolIds)
            ->pluck('name', 'id');

        // 3. Merge manually in PHP
        $results = $applications->map(function ($app) use ($users, $vessels, $tools) {
        $vessel = $vessels->get($app->no_pendaftaran_vesel);

            return [
                'id'                    => $app->id,
                'user_id'               => $app->user_id,
                'user_name'             => $users[$app->user_id] ?? null,
                'no_pendaftaran_vesel'  => $app->no_pendaftaran_vesel,
                'vessel_no'             => $vessel->no_pendaftaran ?? null,
                'zon'                   => $vessel->zon ?? null,
                'peralatan_utama_name'  => $vessel ? DB::table('code_masters')->where('id', $vessel->peralatan_utama)->value('name') : null,
                'peralatan_name'        => $tools[$app->peralatan_ditukar] ?? null,
                'peralatan_asal'        => $app->peralatan_asal,
                'jenis_peralatan'       => $app->jenis_peralatan,
                'created_at'            => $app->created_at,
                'status_permohonan'     => $app->status_permohonan,
                'tarikh_kelulusan'      => $app->approval_at,
                'pegawai_semakan'       => $app->pegawai_semakan,
                'status_semakan_pegawai' => $app->status_semakan_pegawai,
                'no_rujukan'            => $app->no_rujukan,
                // add other fields from $app as needed
            ];
        });

        // Convert to array if needed
        $resultsArray = $results->toArray();

        return $resultsArray;
    }

    function fadList()
    {
        return view('app.pptpu.fad_list', [
            'applications' => $this->getApprovalList()
        ]);
    }

    function pptpu_review($id, $user_id)
    {
        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'users.username as nokp',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.grt as grt',
                'vessels.license_end as tarikh_tamat_lesen_vesel',
                'vessels.negeri as negeri',
                'vessels.daerah as daerah',
                'vessels.pangkalan as pangkalan',
                'vessels.zon as zon',
                'cm.name as peralatan_utama_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST('" . $user_id . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.id', $id)
            ->first();

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.user_id', $user_id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->get()
            ->toArray();

        if($applications->rayuan_detail != null) {
            $rayuan = DB::table('application_tpu_rayuan')
                ->where('id_application', $applications->id)
                ->get();  
        }

        $document = DB::table('application_support_document')
            ->where('id_application', $applications->id)
            ->where('type', 1) // 1 = pptpu
            ->get();

        $document_pegawai = DB::table('application_support_document')
            ->where('id_application', $applications->id)
            ->where('type', 2) // 2 = dokumen sokongan pegawai
            ->get();

        $getVesselTools = CodeMaster::select('id', 'name')->where('is_active', 1)->where('type', 'peralatan')->get()->toArray();

        $role = null;
        if (!empty($applications->user_id)) {
            $user = User::find($applications->user_id);
            if ($user) {
                $role = $user->roles()->pluck('name')->first();
            }
        }

        $no_pendaftaran_vesel = $applications ? $applications->no_pendaftaran_vesel : null;

        $historyApplication = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'cm_asal.name as peralatan_asal_name'
            )
            ->leftJoin('code_masters as cm_asal', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_asal COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm_asal.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', $user_id)
            ->where(DB::raw("application_change_vessel_tool.no_pendaftaran_vesel COLLATE utf8mb4_unicode_ci"), $no_pendaftaran_vesel)
            ->whereNull('application_change_vessel_tool.deleted_at')
            ->get();

        $engine = DB::table('enjin')
            ->where('no_pendaftaran', $applications->vessel_no)
            ->first();

        $vesselSpec = DB::table('inspections')
            ->select('inspections.*', 'lpi_vessels.*', 'lpi_engines.*')
            ->leftjoin('full_inspection_lpis', 'inspections.id', '=', 'full_inspection_lpis.inspection_id')
            ->leftjoin('lpi_vessels', 'full_inspection_lpis.id', '=', 'lpi_vessels.full_inspection_lpi_id')
            ->leftjoin('lpi_engines', 'full_inspection_lpis.id', '=', 'lpi_engines.full_inspection_lpi_id')
            ->where('inspections.vessel_id', $applications->no_pendaftaran_vesel)
            ->first();

        $approvalHistory = DB::table('application_change_vessel_tool_approval_log')
            ->select(
                'application_change_vessel_tool_approval_log.*',
                'users.name as pegawai_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool_approval_log.user_id_pegawai COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id COLLATE utf8mb4_unicode_ci')
                );
            })
            ->where('application_change_vessel_tool_approval_log.id_application', $id)
            ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
            ->get();

        // 2️⃣ Collect all related peralatan_asal and peralatan_ditukar IDs
        $asalIds   = $historyApplication->pluck('peralatan_asal')->filter()->unique();
        $ditukarIds = $historyApplication->pluck('peralatan_ditukar')->filter()->unique();

        // 3️⃣ Fetch names from code_masters separately
        $asal = DB::table('code_masters')
            ->whereIn('id', $asalIds)
            ->pluck('name', 'id');

        $ditukar = DB::table('code_masters')
            ->whereIn('id', $ditukarIds)
            ->pluck('name', 'id');

        $role = null;
        if (!empty($applications->user_id)) {
            $user = User::find($applications->user_id);
            if ($user) {
                $role = $user->roles()->pluck('name')->first();
            }
        }

        // 4️⃣ Merge all into a single array
        $result = $historyApplication->map(function ($app) use ($asal, $ditukar) {
            return [
                'id'                     => $app->id,
                'user_id'                => $app->user_id,
                'tarikh_permohonan'      => $app->created_at,
                'tarikh_kelulusan'       => $app->approval_at,
                'peralatan_asal'         => $app->peralatan_asal,
                'peralatan_asal_name'    => $asal[$app->peralatan_asal] ?? null,
                'peralatan_ditukar'      => $app->peralatan_ditukar,
                'peralatan_ditukar_name' => $ditukar[$app->peralatan_ditukar] ?? null,
                // add other fields as needed
            ];
        });

        $result = $result->toArray();

        return view('app.pptpu.review', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'vesselSpec' => $vesselSpec,
            'role' => $role,
            'rayuan' => $rayuan ?? null,
            'document' => $document ?? null,
            'document_pegawai' => $document_pegawai ?? null
        ]);
    }

    function atf_review($id, $user_id)
    {
        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'users.username as nokp',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.grt as grt',
                'vessels.license_end as tarikh_tamat_lesen_vesel',
                'vessels.negeri as negeri',
                'vessels.daerah as daerah',
                'vessels.pangkalan as pangkalan',
                'vessels.zon as zon',
                'cm.name as peralatan_utama_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->where('application_change_vessel_tool.no_pendaftaran_vesel', DB::raw("CAST('" . $user_id . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.id', $id)
            ->first();

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.id', $user_id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->get()
            ->toArray();

        $getVesselTools = CodeMaster::select('id', 'name')->where('is_active', 1)->where('type', 'peralatan')->get()->toArray();

        $no_pendaftaran_vesel = $applications ? $applications->no_pendaftaran_vesel : null;

        $historyApplication = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'cm_asal.name as peralatan_asal_name'
            )
            ->leftJoin('code_masters as cm_asal', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_asal COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm_asal.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', $user_id)
            ->where(DB::raw("application_change_vessel_tool.no_pendaftaran_vesel COLLATE utf8mb4_unicode_ci"), $no_pendaftaran_vesel)
            ->whereNull('application_change_vessel_tool.deleted_at')
            ->get();

        $engine = DB::table('enjin')
            ->where('no_pendaftaran', $applications->vessel_no)
            ->first();

        $vesselSpec = DB::table('inspections')
            ->select('inspections.*', 'lpi_vessels.*', 'lpi_engines.*')
            ->leftjoin('full_inspection_lpis', 'inspections.id', '=', 'full_inspection_lpis.inspection_id')
            ->leftjoin('lpi_vessels', 'full_inspection_lpis.id', '=', 'lpi_vessels.full_inspection_lpi_id')
            ->leftjoin('lpi_engines', 'full_inspection_lpis.id', '=', 'lpi_engines.full_inspection_lpi_id')
            ->where('inspections.vessel_id', $applications->no_pendaftaran_vesel)
            ->first();

        $atf = DB::table('application_atf')
            ->where('vessel_id', $user_id)
            ->first();

        $approvalHistory = DB::table('application_change_vessel_tool_approval_log')
            ->select(
                'application_change_vessel_tool_approval_log.*',
                'users.name as pegawai_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool_approval_log.user_id_pegawai COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id COLLATE utf8mb4_unicode_ci')
                );
            })
            ->where('application_change_vessel_tool_approval_log.id_application', $id)
            ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
            ->get();

        $role = null;
        if (!empty($applications->user_id)) {
            $user = User::find($applications->user_id);
            if ($user) {
                $role = $user->roles()->pluck('name')->first();
            }
        }    

        // 2️⃣ Collect all related peralatan_asal and peralatan_ditukar IDs
        $asalIds   = $historyApplication->pluck('peralatan_asal')->filter()->unique();
        $ditukarIds = $historyApplication->pluck('peralatan_ditukar')->filter()->unique();

        // 3️⃣ Fetch names from code_masters separately
        $asal = DB::table('code_masters')
            ->whereIn('id', $asalIds)
            ->pluck('name', 'id');

        $ditukar = DB::table('code_masters')
            ->whereIn('id', $ditukarIds)
            ->pluck('name', 'id');

        // 4️⃣ Merge all into a single array
        $result = $historyApplication->map(function ($app) use ($asal, $ditukar) {
            return [
                'id'                     => $app->id,
                'user_id'                => $app->user_id,
                'tarikh_permohonan'      => $app->created_at,
                'tarikh_kelulusan'       => $app->approval_at,
                'peralatan_asal'         => $app->peralatan_asal,
                'peralatan_asal_name'    => $asal[$app->peralatan_asal] ?? null,
                'peralatan_ditukar'      => $app->peralatan_ditukar,
                'peralatan_ditukar_name' => $ditukar[$app->peralatan_ditukar] ?? null,
                // add other fields as needed
            ];
        });

        $result = $result->toArray();

        return view('app.pptpu.review_atf', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'vesselSpec' => $vesselSpec,
            'atf' => $atf,
            'role' => $role
        ]);
    }

    function updateAtfReview($id,$status,$place,$spesis)
    {
        dd($id,$status,$place,$spesis);
        $vessel_id = DB::table('application_change_vessel_tool')
            ->where('id', $validated['id_application'])
            ->first();
        

        if($status == 1){
            DB::table('application_atf')
            ->where('id_application', $id)
            ->update([
                'terms_change' => $status,
                'place_change_fishing' => $place,
                'fish_species_fishing_request' => $spesis
            ]);
        }

        // Update application_atf table
        DB::table('application_atf')
            ->where('id_application', $id)
            ->update([
                'terms_change' => $status
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Maklumat ATF berjaya dikemaskini.'
        ]);
    }

    function updateAtfReceived(Request $request)
    {
       
        // Validate input
        $rules = [
            'id_application' => 'required|integer|min:1',
            'no_pendaftaran_rfmo' => 'required|string|max:100',
            'tarikh_serahan_sijil_atf' => 'required|date|date_format:Y-m-d',
        ];
        $validated = $request->validate($rules);

        $vessel_id = DB::table('application_change_vessel_tool')
            ->where('id', $validated['id_application'])
            ->first();
        
        // Update application_atf table
        DB::table('application_atf')
            ->where('vessel_id', $vessel_id->no_pendaftaran_vesel)
            ->update([
            'rfmo_number' => $validated['no_pendaftaran_rfmo'],
            'date_return_old_atf' => $validated['tarikh_serahan_sijil_atf'],
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Maklumat ATF berjaya dikemaskini.'
        ]);
    }

    function review_submit(Request $request)
    {
        return $this->addApplicationReview($request);
    }

    function addApplicationReview($request)
    {
        $id_log_pegawai = null;
        $status_semakan_pegawai = null;
        $status_permohonan = null;
        $idPegawai = null;
        $no_pin = null;
        $log_ssd_kdp = null;
        $rules = [
            'id_application' => 'required|exists:application_change_vessel_tool,id',
            'user_id_pegawai' => 'required|exists:users,id',
            'ulasan_pegawai_penggesahan' => 'sometimes|string|max:255',
            'ulasan_pegawai_penggesahan_atf' => 'sometimes|string|max:255',
            'pegawai_semakan' => 'sometimes|integer',
            'status_semakan_pegawai' => 'sometimes|integer',
            'status_semakan_pegawai_atf' => 'sometimes|integer',
            'vesel_id' => 'sometimes|string|exists:vessels,id'
        ];

        if(auth()->user()->hasRole('FA (D)')) {
            
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 0;
            }
            else {
                $idPegawai = 2; // sent to KDP
            }
            $id_log_pegawai = 1;
        }
        if(auth()->user()->hasRole('KDP')) {
            if($request['status_semakan_pegawai'] == 1 && isset($request['ssd_ulasan'])) { 
                $id_log_pegawai = 2;
            }
            if($request['status_semakan_pegawai'] == 2 && isset($request['ssd_ulasan'])) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 2;
            }
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 1;
            }
            elseif($request['status_semakan_pegawai'] == 4) {
                $status_permohonan = 4; // status permohonan = 4 tidak disokong
                $idPegawai = 1;
            }
            elseif(isset($request['semakan_bayaran']) == 1) {
                $idPegawai = 2;
            }
            else {
                $veselNegeri = $this->checkVesselState($request['vesel_id']);
                if($veselNegeri == 'Sarawak') {
                    $idPegawai = 3; // PPW
                    $status_permohonan = 1; // status permohonan = 1
                }
                else {
                    $idPegawai = 4; // FA (N)
                    $status_permohonan = 1; // status permohonan = 1
                }
            }
            $id_log_pegawai = 2;
        }
        if(auth()->user()->hasRole('PPW')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 2;
            }
            elseif($request['status_semakan_pegawai'] == 4) {
                $status_permohonan = 4; // status permohonan = 4 tidak disokong
                $idPegawai = 2;
            }
            else {
                $idPegawai = 4;
                $status_permohonan = 1; // status permohonan = 1
            }
            $id_log_pegawai = 3;
        }
        if(auth()->user()->hasRole('FA (N)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 2;
            }
            else {
                $idPegawai = 5; // sent to KC (N)
                $status_permohonan = 1; // status permohonan = 1
            }
            $id_log_pegawai = 4;

        }
        if(auth()->user()->hasRole('KC (N)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 4;
            }
            elseif($request['status_semakan_pegawai'] == 4) {
                $status_permohonan = 4; // status permohonan = 4 tidak disokong
                $idPegawai = 4;
            }
            else {
                $idPegawai = 6;
                $status_permohonan = 1; // status permohonan = 1
            }
            $id_log_pegawai = 5;

        }
        if(auth()->user()->hasRole('PPN')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 5;
            }
            if($request['status_semakan_pegawai'] == 5 && $request['vesel_grt'] <= 40 && $request['jenis_peralatan'] != 2) {
                $status_permohonan = 5; // status permohonan = 5 lulus
                $idPegawai = 0; // sent to pemohon 
                $no_pin = $this->generatePinNo();
            }
            if($request['status_semakan_pegawai'] == 5 && $request['vesel_grt'] > 40 && $request['jenis_peralatan'] != 2) {
                
                $status_permohonan = 1; // status permohonan = 5 lulus
                $idPegawai = 0; // sent to pemohon 
                $idPegawai = 8;
                $request['status_semakan_pegawai'] == 1;
            }
            // if($request['status_semakan_pegawai'] == 1 && $request['vesel_grt'] > 40 && $request['jenis_peralatan'] != 2) {
            //     $idPegawai = 8; // sent to PL/PPPLD/PT (HQ) 
            //     $status_permohonan = 1;
            // }
            if($request['status_semakan_pegawai'] == 1 && $request['jenis_peralatan'] == 2) {
                $idPegawai = 8; // sent to PL/PPPLD/PT (HQ)
                $status_permohonan = 1;
            }
            if($request['status_semakan_pegawai'] == 2 && $request['jenis_peralatan'] == 2) {
                $idPegawai = 5;
                $status_permohonan = 2;
            }
            if($request['status_semakan_pegawai'] == 6) {
                $idPegawai = 0;// sent to pemohon 
                $status_permohonan = 6; 
            }
            $id_log_pegawai = 6;
        }
        if(auth()->user()->hasRole('JPLS')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 5;
            }
            else {
                $idPegawai = 8; // sent to PL/PPPLD/PT (HQ) 
                $status_permohonan = 1; // status permohonan = 1
            }
            $id_log_pegawai = 6;
        }
        if(auth()->user()->hasRole('PL (HQ)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 6;
            }
            else {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 13; // status permohonan = 13 rayuan
                }
                else {
                    $status_permohonan = 1; // status permohonan = 1
                }
                $idPegawai = 9; // sent to KCPL/PLD/KC PT (HQ) 
            }
            $id_log_pegawai = 8;
        }
        if(auth()->user()->hasRole('PPPLD (HQ)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 6;
            }
            else {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 13; // status permohonan = 13 rayuan
                }
                else {
                    $status_permohonan = 1; // status permohonan = 1
                }
                $idPegawai = 9; // sent to KCPL/PLD/KC PT (HQ) 
            }
            $id_log_pegawai = 8;
        }
        if(auth()->user()->hasRole('PT (HQ)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 6;
                
            }
            elseif(isset($request['atf']) && $request['atf'] == 1) {
                $idPegawai = 14;

                if($request['status_semakan_pegawai'] == 1) {
                    $this->updateAtfReview($request['id_application'], $request['status_semakan_pegawai'], $request['kawasan_ikan'], $request['spesis_ikan']);
                }
                else {
                    $this->updateAtfReview($request['id_application'], $request['status_semakan_pegawai'], null, null);
                }
            }
            else {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 13; // status permohonan = 13 rayuan
                }
                else {
                    $status_permohonan = 1; // status permohonan = 1
                }
                $idPegawai = 9; // sent to KCPL/PLD/KC PT (HQ)
            }
            $id_log_pegawai = 8;
        }
        if(auth()->user()->hasRole('KCPL (HQ)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 8;
            }
            else {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 13; // status permohonan = 13 rayuan
                }
                else {
                    $status_permohonan = 1; // status permohonan = 1
                }
                $idPegawai = 14;
            }
            $id_log_pegawai = 9;
        }
        if(auth()->user()->hasRole('PLD (HQ)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 8;
            }
            else {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 13; // status permohonan = 13 rayuan
                }
                else {
                    $status_permohonan = 1; // status permohonan = 1
                }
                $idPegawai = 14;
            }
            $id_log_pegawai = 9;
        }
        if(auth()->user()->hasRole('KC PT (HQ)')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 8;
            }
            else {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 13; // status permohonan = 13 rayuan
                }
                else {
                    $status_permohonan = 1; // status permohonan = 1
                }
                $idPegawai = 14;
            }
            $id_log_pegawai = 9;
        }
        if(auth()->user()->hasRole('PKBSPT')) {
            $idPegawai = 0;
            if($request['status_semakan_pegawai'] == 5) {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 14; // status permohonan = 14 rayuan lulus
                }
                else {
                    $status_permohonan = 5; // status permohonan = 5 lulus
                }
                $idPegawai = 0; 
                $no_pin = $this->generatePinNo();
            }
            if($request['status_semakan_pegawai'] == 6) {
                if($request['status_permohonan_checker'] == 13) {
                    $status_permohonan = 15; // status permohonan = 15 rayuan tak lulus
                }
                else {
                    $status_permohonan = 6; // status permohonan = 6 tidak lulus
                }
                $idPegawai = 0;  
            }
            if($request['status_semakan_pegawai'] == 2) {
                $idPegawai = 9; // sent to KC PL/PPPLD/PT (HQ) 
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
            }
            if(isset($request['atf']) && $request['atf'] == 1) {
                if($request['status_semakan_pegawai'] == 2 || $request['status_semakan_pegawai'] == 4) {
                    $idPegawai = 10;
                }
                else {
                    $idPegawai = 15;
                }
            }
            $id_log_pegawai = 14;
        }
        if(auth()->user()->hasRole('KP')) {
            if(isset($request['atf']) && $request['atf'] == 1) {
                if($request['status_semakan_pegawai_atf'] == 5 || $request['status_semakan_pegawai_atf'] == 6) {
                    $idPegawai = 9;

                    //update application_atf
                    DB::table('application_atf')
                    ->where('id_application', $request['id_application'])
                    ->update([
                        'status' => $request['status_semakan_pegawai_atf']
                    ]);

                    //get application detail
                    $application = DB::table('application_change_vessel_tool')
                                    ->leftJoin('users', function($join) {
                                        $join->on(
                                            DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                                            '=',
                                            DB::raw('users.id collate utf8mb4_unicode_ci')
                                        );
                                    })
                                    ->where('application_change_vessel_tool.id', $request['id_application'])
                                    ->first();

                    //send email to pemohon
                    $emailApplication = DB::table('users')
                                ->select(
                                    'email'
                                )
                                ->where('id', $application->user_id)
                                ->first();

                    if($emailApplication) {
                        $data = [
                            'application' => $application
                        ];

                        Mail::to($emailApplication->email)->send(new AtfStatusMail($data));
                    }
                }
                else {
                    $idPegawai = 14;
                }
            } 
            $id_log_pegawai = 15;
        }

        $validated = $request->validate($rules);

        $application = Pptpu::find($validated['id_application']);

        if (!$application) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }

        if(!isset($validated['ulasan_pegawai_penggesahan'])) {
            $ulasan_pegawai_penggesahan = $validated['ulasan_pegawai_penggesahan_atf'];
        } else {
            $ulasan_pegawai_penggesahan = $validated['ulasan_pegawai_penggesahan'];
        }

        if(!isset($validated['status_semakan_pegawai'])) {
            $status_semakan_pegawai = $validated['status_semakan_pegawai_atf'];
        } else {
            if(isset($request['vesel_grt']) && (int)$request['vesel_grt'] > 40 && $request['jenis_peralatan'] == 1 && auth()->user()->hasRole('PPN') && $request['status_semakan_pegawai'] == 5) {
                $status_semakan_pegawai = 1;
            }
            else {
                $status_semakan_pegawai = $validated['status_semakan_pegawai'];
            }
        }

        $application->pegawai_semakan = $idPegawai;
        $application->status_semakan_pegawai = $status_semakan_pegawai;
        if(isset($status_permohonan)) {
            $application->status_permohonan = $status_permohonan;
        }
        if(isset($request['jenis_peralatan']) != 2 && ($status_permohonan == 5 || $status_permohonan == 14)) {
            $application->approval_at = now();
        }
        if(isset($no_pin)) {
            $application->no_pin = $no_pin;
        }
        
        $application->save();

        if(isset($status_permohonan) && ($status_permohonan == 5 || $status_permohonan == 6 || $status_permohonan == 13 || $status_permohonan == 14)) {

            // send email to user
            $application = DB::table('application_change_vessel_tool')
                            ->leftJoin('users', function($join) {
                                $join->on(
                                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                                    '=',
                                    DB::raw('users.id collate utf8mb4_unicode_ci')
                                );
                            })
                            ->leftjoin('application_change_vessel_tool_approval_log', function($join) {
                                $join->on(
                                    DB::raw('application_change_vessel_tool.id'),
                                    '=',
                                    DB::raw('application_change_vessel_tool_approval_log.id_application')
                                )
                                ->select('application_change_vessel_tool.*', 'application_change_vessel_tool_approval_log.*')
                                ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
                                ->limit(1);

                            })
                            ->where('application_change_vessel_tool.id', $request['id_application'])
                            ->first();
        

            $emailApplication = DB::table('users')
                                ->select(
                                    'email'
                                )
                                ->where('id', $application->user_id)
                                ->first();

            if($emailApplication) {
                $data = [
                    'application' => $application,
                    'no_pin' => $no_pin
                ];

                Mail::to($emailApplication->email)->send(new ApplicationStatusMail($data));
            }
        }

        if (!$application) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }
        
        // Log the review action
        $logData = [
            'id_application' => $validated['id_application'],
            'user_id_pegawai' => $validated['user_id_pegawai'],
            'ulasan_pegawai_penggesahan' => $ulasan_pegawai_penggesahan,
            'status_semakan_pegawai' => $status_semakan_pegawai,
            'id_log_pegawai' => $id_log_pegawai,
            'created_by' => auth()->id(),
        ];

        if ($id_log_pegawai == 15) {
            $logData['jenis_peralatan'] = 2;
        }

        ApplicationChangeVesselToolApprovalLog::create($logData);

        return response()->json([
            'status' => 'success',
            'message' => 'Semakan permohonan telah berjaya disimpan.'
        ]);
    }

    public function sentPinToPemohon($no_pin)
    {
        $application = DB::table('application_change_vessel_tool')
                        ->leftJoin('users', function($join) {
                            $join->on(
                                DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                                '=',
                                DB::raw('users.id collate utf8mb4_unicode_ci')
                            );
                        })
                        ->where('application_change_vessel_tool.no_pin', $no_pin)
                        ->first();

        $data = [
            'application' => $application,
            'no_pin' => $no_pin
        ];

        $emailApplication = DB::table('users')
                            ->select(
                                'email'
                            )
                            ->where('id', $application->user_id)
                            ->first();

        if($emailApplication) {
            Mail::to($emailApplication->email)->send(new ApplicationPinMail($data));
        }
    }

    public function uploadSijilAtf(Request $request)
    {
        
        $rules = [
            'sijil_atf' => 'required|file|mimes:pdf|max:2048',
            'id_application' => 'required|exists:application_change_vessel_tool,id'
        ];

        $validated = $request->validate($rules);

        
        if ($request->hasFile('sijil_atf')) {
            $file = $request->file('sijil_atf');
            $filename = time() . '_' . $file->getClientOriginalName();
            //$filePath = 'sijil_atf/' . $filename;
			$filePath = $file->storeAs('sijil_atf', $fileName, 'public');
            //$file->move(public_path('sijil_atf'), $filename);
            
            // Update the application_atf table with the file path
            DB::table('application_atf')
                ->where('id_application', $validated['id_application'])
                ->update(['document_atf' => $filePath]);

            $application = DB::table('application_change_vessel_tool')
                            ->leftJoin('users', function($join) {
                                $join->on(
                                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                                    '=',
                                    DB::raw('users.id collate utf8mb4_unicode_ci')
                                );
                            })
                            ->leftjoin('application_change_vessel_tool_approval_log', function($join) {
                                $join->on(
                                    DB::raw('application_change_vessel_tool.id'),
                                    '=',
                                    DB::raw('application_change_vessel_tool_approval_log.id_application')
                                )
                                ->select('application_change_vessel_tool.*', 'application_change_vessel_tool_approval_log.*')
                                ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
                                ->limit(1);

                            })
                            ->where('application_change_vessel_tool.id', $request['id_application'])
                            ->first();
            

            $data = [
                'application' => $application
            ];

            //sent email to pemohon
            $emailApplication = DB::table('users')
                                ->select(
                                    'email'
                                )
                                ->where('id', $application->user_id)
                                ->first();

            // dd($emailApplication);

            if($emailApplication) {
                Mail::to($emailApplication)->send(new AtfStatusMail($data));
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Sijil ATF berjaya dimuat naik.',
                'data' => [
                    'sijil_atf_path' => $filePath
                ]
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiada fail yang dimuat naik.'
            ], 400);
        }
    }

    function checkVesselState($vessel_id)
    {
        $vessel = Vessel::select('negeri')->where('id', $vessel_id)
            ->first();

        if ($vessel) {
            return $vessel->negeri;
        } else {
            return null;
        }
    }

    public function senaraiKelulusanAtf()
    {
        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.zon as vessel_zone',
                'cm.name as peralatan_utama_name',
                'atf.*',
            )
            ->leftJoin('application_atf as atf', 'application_change_vessel_tool.no_pendaftaran_vesel', '=', 'atf.vessel_id')
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->whereIn('application_change_vessel_tool.status_permohonan', [5,14])
            ->where('application_change_vessel_tool.jenis_peralatan', 2)
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST('" . auth()->id() . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('atf.status', 5)
            ->orderBy('application_change_vessel_tool.created_at', 'desc')
            ->get();


        return view('app.pptpu.senarai_kelulusan_atf', [
            'applications' => $applications
        ]);
    }

    public function perakuanAtf($id)
    {
        $applications_atf = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'vessels.no_pendaftaran as vessel_no',
                'cm.name as peralatan_utama_name',
                'atf.*',
            )
            ->leftJoin('application_atf as atf', 'application_change_vessel_tool.no_pendaftaran_vesel', '=', 'atf.vessel_id')
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->whereIn('application_change_vessel_tool.status_permohonan', [5,14])
            ->where('application_change_vessel_tool.jenis_peralatan', 2)
            ->where('application_change_vessel_tool.user_id', auth()->id())
            ->where('atf.vessel_id', $id)
            ->where('atf.status', 5)
            ->orderBy('application_change_vessel_tool.created_at', 'desc')
            ->first();

        return view('app.pptpu.perakuan_atf', [
            'applications_atf' => $applications_atf
        ]);
    }

    public function bayarAtf()
    {
        $applications_atf = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.zon as vessel_zone',
                'cm.name as peralatan_utama_name',
                'atf.*',
            )
            ->leftJoin('application_atf as atf', 'application_change_vessel_tool.no_pendaftaran_vesel', '=', 'atf.vessel_id')
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->whereIn('application_change_vessel_tool.status_permohonan', [5,14])
            ->where('application_change_vessel_tool.jenis_peralatan', 2)
            ->where('atf.status', 5)
            ->orderBy('application_change_vessel_tool.created_at', 'desc')
            ->get();

        return view('app.pptpu.pembayaran-atf', [
            'applications_atf' => $applications_atf
        ]);
    }


    public function perakuanAtfTerima(Request $request)
    {
        $rules = [
            'id_application' => 'required|exists:application_change_vessel_tool,no_pendaftaran_vesel',
            'perakuan_atf' => 'accepted'
        ];

        $validated = $request->validate($rules);

        DB::table('application_atf')
            ->where('vessel_id', $validated['id_application'])
            ->update(['perakuan_atf' => 1]);

        return response()->json([
            'status' => 'success',
            'message' => 'Perakuan ATF telah diterima.'
        ]);
    }

    function rayuan_submit(Request $request)
    {
        $fileName = null;
        $find = DB::table('application_change_vessel_tool')
            ->where('id', $request->id_application);

        if(!$find) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }

        $descriptions = $request->input('file_descriptions', []);
        $attachments  = $request->file('attachments', []);

        $filesData = [];

        foreach ($attachments as $index => $file) {
            $desc = $descriptions[$index] ?? 'No description';

            // Store file
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('rayuan', $fileName, 'public');
            //$filePath = $file->move(public_path('rayuan'), $fileName);
            $receiptId = DB::table('application_tpu_rayuan')->insertGetId([
                'id_application'=> $request->id_application,
                'rayuan_doc'  => $fileName ?? null,
                'rayuan_doc_details' => $desc ?? null,
                'created_at'    => now(),
                'created_by'    => auth()->user()->id,
                'updated_at'    => now(),
            ]);
        }

        Db::table('application_change_vessel_tool')
            ->where('id', $request->id_application)
            ->update([
                'status_permohonan' => 13,
                'pegawai_semakan' => 8,
                'rayuan_detail' => $request->appealReason ?? null,
                'rayuan_at' => now()
            ]);
        ApplicationChangeVesselToolApprovalLog::create([
            'id_application' => $request->id_application,
            'user_id_pegawai' => auth()->user()->id,
            'ulasan_pegawai_penggesahan' => 'Rayuan telah dikemukakan oleh pemohon',
            'status_semakan_pegawai' => 0,
            'id_log_pegawai' => 0,
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Rayuan telah dihantar.'
        ]);


    }
    

    function pptpu_edit($id)
    {

        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'vessels.no_pendaftaran as vessel_no',
                'cm.name as peralatan_utama_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST('" . auth()->id() . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.id', $id)
            ->first();

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.user_id', auth()->user()->id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->get()
            ->toArray();

        $getVesselTools = CodeMaster::select('id', 'name')->where('is_active', 1)->where('type', 'peralatan')->get()->toArray();

        return view('app.pptpu.edit', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools
        ]);
        
    }

    function vesselTools($vessel_id)
    {
        $vessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name', 'pp_pt_01_applications.payload as peralatan_tambahan')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->leftjoin('pp_pt_01_applications', function($join) {
                $join->on(
                    DB::raw('vessels.id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('pp_pt_01_applications.vessel_id collate utf8mb4_unicode_ci')
                );
            })
            ->where('vessels.user_id', auth()->user()->id)
            ->where('vessels.id', $vessel_id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->first();

        if ($vessel) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'no_pendaftaran' => $vessel->no_pendaftaran,
                    'peralatan_utama' => $vessel->peralatan_utama,
                    'peralatan_utama_name' => $vessel->peralatan_utama_name,
                    'id' => $vessel->id,
                    'peralatan_tambahan' => $vessel->peralatan_tambahan
                ]
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Vessel not found'
            ], 404);
        }
    }

    function vesselInfo() 
    {
        //get current user vessels
        $vessels = Vessel::select('vessels.id', 'vessels.no_pendaftaran', 'vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.user_id', auth()->user()->id)
            ->where('vessels.is_active', 1)
            ->orderBy('vessels.vessel_no')
            ->get()
            ->toArray();

        //get tools for vessel general
        $tools = CodeMaster::select('id', 'name')
            ->where('is_active', 1)
            ->where('type', 'peralatan')
            ->orderBy('name')
            ->get()
            ->toArray();

        return [
            'vessels' => $vessels,
            'tools' => $tools
        ];
    }

    function cancelApplication($request)
    {
        $pptpu = Pptpu::where('id', $request->id)->whereIn('status_permohonan', [0, 1])->first();
            if ($pptpu) {
                $pptpu->update([
                    'status_permohonan' => 2 // status permohonan = 2
                ]);
                $pptpu->delete(); // Soft delete

                return response()->json([
                    'status' => 'success',
                    'message' => 'Permohonan PPTPU telah dibatalkan.',
                    'data' => $pptpu
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Permohonan PPTPU tidak berjaya dibatalkan.'
                ], 500);
            }
    }

    function processApplication($request)
    {

        if($request['submit'])
        {
            $pptpu = Pptpu::where('id', $request->id)->where('status_permohonan', 0)->first();
            if ($pptpu) {
                $pptpu->update([
                    'status_permohonan' => 1, // status permohonan = 1 dihantar ke FA_D
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Permohonan PPTPU telah dihantar.',
                    'data' => $pptpu
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Permohonan PPTPU tidak berjaya dihantar.'
                ], 500);
            }
        }

        //no rujukan hardcode for the moment
        $date = date('Ymd');
        $no_rujukan = $request['no_pendaftaran'].".DOF.".$date;

        $request->merge([
            'no_rujukan' => $no_rujukan,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
            'status_permohonan' => 0, // status permohonan = 0
        ]);

        $rules = [
            'user_id'            => 'required|uuid|exists:users,id',
            'no_pendaftaran_vesel' => 'required|string|max:255',
            'peralatan_asal'     => 'required|string|max:255',
            'no_rujukan'         => 'required|string|max:255',
            'created_by'         => 'required|uuid|exists:users,id',
            'updated_by'         => 'required|uuid|exists:users,id',
            'peralatan_ditukar'  => 'required|string|max:255',
            'jenis_peralatan'    => 'required|string|max:255',
            'alasan_tukar'       => 'required|string|max:1000',
            'dokumen_sokongan'     => 'required|array|min:1',
            'dokumen_sokongan.*'   => 'file|mimes:pdf|max:10240',
            'perakuan_permohonan'=> 'required|integer|digits:1',
            'perakuan_bersyarat' => 'sometimes|integer|digits:1',
            'status_permohonan'  => 'required|integer|min:0|max:10',
            'pegawai_semakan'  => 'sometimes|integer|min:0|max:20',
        ];



        $validated = $request->validate($rules);

        //find if already sent application not yet confirmed
        $existingPptpu = Pptpu::where('user_id', $validated['user_id'])
            ->whereIn('status_permohonan', [0,1,2,13])
            ->where('no_pendaftaran_vesel', $validated['no_pendaftaran_vesel'])
            ->whereNull('deleted_at')
            ->first();

        if ($existingPptpu) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan PPTPU untuk vessel ini masih belum dihantar / sedang diproses. Anda tidak dibenarkan untuk menghantar permohonan baru.'
            ], 400);
        }

        $fileName = null;

        if($validated['jenis_peralatan'] == 'Tradisi'){
            $validated['jenis_peralatan'] = 1;
        } else if($validated['jenis_peralatan'] == 'Komersil'){
            $validated['jenis_peralatan'] = 2;
        } else {
            $validated['jenis_peralatan'] = null;
        }

        if(isset($request['sent'])) {
            $validated['pegawai_semakan'] = 1; // FA (D)
            $validated['status_permohonan'] = 1; // status permohonan = 1 dihantar ke FA_D
        }

        $validated['dokumen_sokongan'] = $fileName;
        $validated['status_semakan_pegawai'] = 1;

        if(isset($request['type_upload']) && $request['type_upload'] == 1) {
            $type_upload = 2;
        }
        else {
            $type_upload = 1;
        }
        
        $pptpu = Pptpu::create($validated);

        if ($request->hasFile('dokumen_sokongan')) {
            foreach ($request->file('dokumen_sokongan') as $file) {
                if ($file && $file->isValid()) {
                    $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                    // $file->move(public_path('dokumen_sokongan'), $fileName);
                    $file->storeAs('dokumen_sokongan', $fileName, 'public');

                    DB::table('application_support_document')->insert([
                        'id_application' => $pptpu->id,
                        'filename' => $fileName,
                        'type' => $type_upload,
                    ]);

                }
            }
        }

        //log 
        ApplicationChangeVesselToolApprovalLog::create([
            'id_application' => $pptpu->id,
            'user_id_pegawai' => auth()->id(),
            'ulasan_pegawai_penggesahan' => 'Permohonan dihantar oleh pemohon',
            'status_semakan_pegawai' => 0,
            'id_log_pegawai' => 0,
            'jenis_peralatan' => $validated['jenis_peralatan'],
            'created_by' => auth()->id(),
        ]);

        if ($pptpu) {
            return response()->json([
            'status' => 'success',
            'message' => 'Permohonan PPTPU telah berjaya dibuat.',
            'data' => $pptpu
            ]);
        } else {
            return response()->json([
            'status' => 'error',
            'message' => 'Permohonan PPTPU tidak berjaya dibuat.'
            ], 500);
        }

        
    }

    public function saveDokumen(Request $request)
    {
        $rules = [
            'id_application' => 'required|exists:application_change_vessel_tool,id',
            'dokumen_sokongan_pegawai' => 'required|array|min:1',
            'dokumen_sokongan_pegawai.*' => 'file|mimes:pdf|max:10240',
            'type_upload' => 'required|in:1,2',
        ];

        $validated = $request->validate($rules);

        $fileName = null;

        if(isset($request['type_upload']) && $request['type_upload'] == 1) {
            $type = 2;
        }
        else {
            $type = 1;
        }

        if ($request->hasFile('dokumen_sokongan_pegawai')) {
            foreach ($request->file('dokumen_sokongan_pegawai') as $file) {
                if ($file && $file->isValid()) {
                    $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                    // $file->move(public_path('dokumen_sokongan_pegawai'), $fileName);
                    $file->storeAs('dokumen_sokongan_pegawai', $fileName, 'public');
                    DB::table('application_support_document')->insert([
                        'id_application' => $validated['id_application'],
                        'filename' => $fileName,
                        'type' => $type,
                    ]);
                }
            }
        } 
        return response()->json([
            'status' => 'success',
            'message' => 'Dokumen sokongan telah berjaya dimuat naik.',
        ]);
    }

    function suratKeputusan($id)
    {
        $pptpu = DB::table('application_change_vessel_tool')
                ->select(
                    'application_change_vessel_tool.*',
                    'vessels.no_pendaftaran as vessel_no',
                    'vessels.peralatan_utama',
                    'vessels.license_end',
                    'vessels.negeri',
                    'vessels.daerah',
                    'vessels.pangkalan',
                    'vessels.zon',
                    'vessels.grt',
                    'users.name as user_name',
                    'users.username as nokp',
                    'profile_users.address1',
                    'profile_users.address2',
                    'profile_users.address3',
                    'profile_users.poskod',
                    'cmdistrict.name as district_name',
                    'cmstate.name as state_name',
                )
                ->leftJoin('users', function($join) {
                    $join->on(
                        DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                        '=',
                        DB::raw('users.id collate utf8mb4_unicode_ci')
                    );
                })
                ->leftJoin('profile_users', function ($join) {
                    $join->on(
                        DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                        '=',
                        DB::raw('profile_users.user_id collate utf8mb4_unicode_ci')
                    );
                })
                ->leftJoin('code_masters as cmdistrict', 'profile_users.district', '=', 'cmdistrict.id')
                ->leftJoin('code_masters as cmstate', 'profile_users.state', '=', 'cmstate.id')
                ->leftJoin('vessels', function ($join) {
                    $join->on(
                        DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                        '=',
                        DB::raw('vessels.id collate utf8mb4_unicode_ci')
                    );
                })
                ->where('application_change_vessel_tool.id', $id)
                ->whereNull('application_change_vessel_tool.deleted_at')
                ->first();

        if (!$pptpu) {
            abort(404);
        }

        return view('app.pptpu.surat_keputusan', ['application' => $pptpu]);
    }

    public function ssdLama()
    {

        if(auth()->user()->hasRole('FA (D)')) {
           $idPegawai = 1; 
        }
        if(auth()->user()->hasRole('KDP')) {
           $idPegawai = 2; 
        }

        $applications = DB::table('application_change_vessel_tool')
                ->where('deleted_at', null)
                ->whereIn('status_permohonan', [5, 14]) // lulus
                ->get();
       
        // 2. Get related users, vessels, and code_masters
        $userIds   = $applications->pluck('user_id')->unique()->filter();
        $vesselIds = $applications->pluck('no_pendaftaran_vesel')->unique()->filter();
        $toolIds   = $applications->pluck('peralatan_ditukar')->unique()->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id'); // [id => name]

        $vessels = DB::table('vessels')
            ->whereIn('id', $vesselIds)
            ->get()
            ->keyBy('id'); // full vessel row

        $tools = DB::table('code_masters')
            ->whereIn('id', $toolIds)
            ->pluck('name', 'id');

        // 3. Merge manually in PHP
        $results = $applications->map(function ($app) use ($users, $vessels, $tools) {
        $vessel = $vessels->get($app->no_pendaftaran_vesel);

            return [
                'id'                    => $app->id,
                'user_id'               => $app->user_id,
                'user_name'             => $users[$app->user_id] ?? null,
                'no_pendaftaran_vesel'  => $app->no_pendaftaran_vesel,
                'vessel_no'             => $vessel->no_pendaftaran ?? null,
                'zon'                   => $vessel->zon ?? null,
                'peralatan_utama_name'  => $vessel ? DB::table('code_masters')->where('id', $vessel->peralatan_utama)->value('name') : null,
                'peralatan_name'        => $tools[$app->peralatan_ditukar] ?? null,
                'peralatan_asal'        => $app->peralatan_asal,
                'jenis_peralatan'       => $app->jenis_peralatan,
                'created_at'            => $app->created_at,
                'status_permohonan'     => $app->status_permohonan,
                'tarikh_kelulusan'      => $app->approval_at,
                'pegawai_semakan'       => $app->pegawai_semakan,
                'status_semakan_pegawai' => $app->status_semakan_pegawai,
                'no_rujukan'            => $app->no_rujukan,
                // add other fields from $app as needed
            ];
        });

        // Convert to array if needed
        $resultsArray = $results->toArray();

        return view('app.pptpu.ssd_lama', [
            'applications' => $resultsArray
        ]);
    }

    public function ssd_review($id, $user_id)
    {
        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'users.username as nokp',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.license_end as tarikh_tamat_lesen_vesel',
                'vessels.negeri as negeri',
                'vessels.daerah as daerah',
                'vessels.pangkalan as pangkalan',
                'vessels.zon as zon',
                'cm.name as peralatan_utama_name',
                'application_tpu_ssd.no_ssd_kpn_lama'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('application_tpu_ssd', 'application_change_vessel_tool.id', '=', 'application_tpu_ssd.id_application')
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST('" . $user_id . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.id', $id)
            ->first();

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.user_id', $user_id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->get()
            ->toArray();

        // Group receipts with their items
        $appReceipts = DB::table('application_tpu_receipts')
            ->where('app_id', $id)
            ->get();

        $receiptIds = $appReceipts->pluck('id')->filter();

        $receiptItems = collect();
        if ($receiptIds->isNotEmpty()) {
            $receiptItems = DB::table('application_tpu_receipt_items')
            ->whereIn('application_receipt_id', $receiptIds)
            ->get()
            ->groupBy('application_receipt_id');
        }

        $appPayment = $appReceipts->map(function ($r) use ($receiptItems) {
            $items = $receiptItems->get($r->id) ?? collect();

            return [
            'id' => $r->id,
            'app_id' => $r->app_id,
            'receipt_no' => $r->receipt_no,
            'receipt_date' => $r->receipt_date,
            'attachment_path' => $r->attachment_path,
            'total_amount' => $r->total_amount,
            'created_at' => $r->created_at,
            'updated_at' => $r->updated_at,
            'items' => $items->map(function ($it) {
                return [
                'id' => $it->id,
                'description' => $it->description,
                'amount' => $it->amount,
                'created_at' => $it->created_at,
                'updated_at' => $it->updated_at,
                ];
            })->values()->toArray(),
            ];
        })->toArray();

        $getVesselTools = CodeMaster::select('id', 'name')->where('is_active', 1)->where('type', 'peralatan')->get()->toArray();

        $no_pendaftaran_vesel = $applications ? $applications->no_pendaftaran_vesel : null;

        $historyApplication = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'cm_asal.name as peralatan_asal_name'
            )
            ->leftJoin('code_masters as cm_asal', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_asal COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm_asal.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', $user_id)
            ->where(DB::raw("application_change_vessel_tool.no_pendaftaran_vesel COLLATE utf8mb4_unicode_ci"), $no_pendaftaran_vesel)
            ->whereNull('application_change_vessel_tool.deleted_at')
            ->get();

        $engine = DB::table('enjin')
            ->where('no_pendaftaran', $applications->vessel_no)
            ->first();

        $approvalHistory = DB::table('application_change_vessel_tool_approval_log')
            ->select(
                'application_change_vessel_tool_approval_log.*',
                'users.name as pegawai_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool_approval_log.user_id_pegawai COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id COLLATE utf8mb4_unicode_ci')
                );
            })
            ->where('application_change_vessel_tool_approval_log.id_application', $id)
            ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
            ->get();

        $ssd_lama_baru = DB::table('application_tpu_ssd')
            ->where('application_tpu_ssd.id_application', $id)
            ->get()
            ->toArray();

        // 2️⃣ Collect all related peralatan_asal and peralatan_ditukar IDs
        $asalIds   = $historyApplication->pluck('peralatan_asal')->filter()->unique();
        $ditukarIds = $historyApplication->pluck('peralatan_ditukar')->filter()->unique();

        // 3️⃣ Fetch names from code_masters separately
        $asal = DB::table('code_masters')
            ->whereIn('id', $asalIds)
            ->pluck('name', 'id');

        $ditukar = DB::table('code_masters')
            ->whereIn('id', $ditukarIds)
            ->pluck('name', 'id');
            
        $role = null;
        if (!empty($applications->user_id)) {
            $user = User::find($applications->user_id);
            if ($user) {
                $role = $user->roles()->pluck('name')->first();
            }
        }

        // 4️⃣ Merge all into a single array
        $result = $historyApplication->map(function ($app) use ($asal, $ditukar) {
           
            return [
                'id'                     => $app->id,
                'user_id'                => $app->user_id,
                'tarikh_permohonan'      => $app->created_at,
                'tarikh_kelulusan'       => $app->approval_at,
                'tarikh_rayuan'          => $app->rayuan_at,
                'peralatan_asal'         => $app->peralatan_asal,
                'peralatan_asal_name'    => $asal[$app->peralatan_asal] ?? null,
                'peralatan_ditukar'      => $app->peralatan_ditukar,
                'peralatan_ditukar_name' => $ditukar[$app->peralatan_ditukar] ?? null
                // add other fields as needed
            ];
        });

        $result = $result->toArray();

        return view('app.pptpu.lihat_permohonan', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'appPayment' => $appPayment,
            'ssd_lama_baru' => $ssd_lama_baru,
            'role' => $role
        ]);
    }

    public function cetakKad($id)
    {

        require_once app_path('Library/phpqrcode/qrlib.php');

        // Generate QR into memory, not file
        $data = 'https://yourdomain.com';
        $logoPath = public_path('images/dof_logo.png'); // make sure this file exists

        // === CONFIG ===
        $data = "https://example.com";
        $qrName = 'ssd.png';
        $qrPath = public_path('qrcodes/' . $qrName);
        $qrPublic = asset('qrcodes/' . $qrName);

        $logoFile = public_path('images/dof_logo.png');
        $qrSize = 10; // 1–10
        $margin = 2;

        // Ensure output folder exists
        if (!file_exists(public_path('qrcodes'))) {
            mkdir(public_path('qrcodes'), 0755, true);
        }

        // === STEP 1: Generate base QR ===
        $tempQR = public_path('qrcodes/qrcode_raw.png');
        \QRcode::png($data, $tempQR, QR_ECLEVEL_H, $qrSize, $margin);

        // === STEP 2: Load QR and create white background ===
        $qr = imagecreatefrompng($tempQR);
        $width = imagesx($qr);
        $height = imagesy($qr);

        // Create a new white background image
        $final = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($final, 255, 255, 255);
        imagefill($final, 0, 0, $white);

        // Copy QR onto white background
        imagecopy($final, $qr, 0, 0, 0, 0, $width, $height);
        imagedestroy($qr);

        // === STEP 3: Add logo to center ===
        if (file_exists($logoFile)) {
            $logo = imagecreatefrompng($logoFile);
            imagealphablending($logo, true);
            imagesavealpha($logo, true);

            $lw = imagesx($logo);
            $lh = imagesy($logo);

            // Scale logo to 20% of QR width
            $logo_qr_width = $width * 0.4;
            $scale = $logo_qr_width / $lw;
            $logo_qr_height = $lh * $scale;

            $dst_x = ($width - $logo_qr_width) / 2;
            $dst_y = ($height - $logo_qr_height) / 2;

            imagecopyresampled(
                $final,
                $logo,
                $dst_x,
                $dst_y,
                0,
                0,
                $logo_qr_width,
                $logo_qr_height,
                $lw,
                $lh
            );

            imagedestroy($logo);
        }

        // === STEP 4: Save output with white background ===
        imagepng($final, $qrPath);
        imagedestroy($final);
        @unlink($tempQR);

        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'users.username as nokp',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.grt as grt',
                'vessels.license_end as tarikh_tamat_lesen_vesel',
                'vessels.negeri as negeri',
                'vessels.daerah as daerah',
                'vessels.pangkalan as pangkalan',
                'vessels.zon as zon',
                'cm.name as peralatan_utama_name',
                'cm2.name as peralatan_ditukar_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->leftJoin('code_masters as cm2', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_ditukar COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm2.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST(application_change_vessel_tool.user_id AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.id', $id)
            ->first();
            

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.id', $applications->no_pendaftaran_vesel)
            ->first();

        $profileUser = DB::table('profile_users')
            ->select(
                'profile_users.*',
                'cmdistrict.name as district_name',
                'cmstate.name as state_name',
            )
            ->leftJoin('code_masters as cmdistrict', 'profile_users.district', '=', 'cmdistrict.id')
            ->leftJoin('code_masters as cmstate', 'profile_users.state', '=', 'cmstate.id') 
            ->where('profile_users.user_id', $applications->user_id)
            ->first();

        $no_pendaftaran_vesel = $applications ? $applications->no_pendaftaran_vesel : null;

        $historyApplication = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'cm_asal.name as peralatan_asal_name'
            )
            ->leftJoin('code_masters as cm_asal', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_asal COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm_asal.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', 'application_change_vessel_tool.user_id')
            ->where(DB::raw("application_change_vessel_tool.no_pendaftaran_vesel COLLATE utf8mb4_unicode_ci"), $no_pendaftaran_vesel)
            ->whereNull('application_change_vessel_tool.deleted_at')
            ->get();

        $engine = DB::table('enjin')
            ->where('no_pendaftaran', $applications->vessel_no)
            ->first();

        $vesselSpec = DB::table('inspections')
            ->select('inspections.*', 'lpi_vessels.*', 'lpi_engines.*')
            ->leftjoin('full_inspection_lpis', 'inspections.id', '=', 'full_inspection_lpis.inspection_id')
            ->leftjoin('lpi_vessels', 'full_inspection_lpis.id', '=', 'lpi_vessels.full_inspection_lpi_id')
            ->leftjoin('lpi_engines', 'full_inspection_lpis.id', '=', 'lpi_engines.full_inspection_lpi_id')
            ->where('inspections.vessel_id', $applications->no_pendaftaran_vesel)
            ->first();

        $approvalHistory = DB::table('application_change_vessel_tool_approval_log')
            ->select(
                'application_change_vessel_tool_approval_log.*',
                'users.name as pegawai_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool_approval_log.user_id_pegawai COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id COLLATE utf8mb4_unicode_ci')
                );
            })
            ->where('application_change_vessel_tool_approval_log.id_application', $id)
            ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
            ->get();

        // 2️⃣ Collect all related peralatan_asal and peralatan_ditukar IDs
        $asalIds   = $historyApplication->pluck('peralatan_asal')->filter()->unique();
        $ditukarIds = $historyApplication->pluck('peralatan_ditukar')->filter()->unique();

        // 3️⃣ Fetch names from code_masters separately
        $asal = DB::table('code_masters')
            ->whereIn('id', $asalIds)
            ->pluck('name', 'id');

        $ditukar = DB::table('code_masters')
            ->whereIn('id', $ditukarIds)
            ->pluck('name', 'id');

        // 4️⃣ Merge all into a single array
        $result = $historyApplication->map(function ($app) use ($asal, $ditukar) {
            return [
                'id'                     => $app->id,
                'user_id'                => $app->user_id,
                'tarikh_permohonan'      => $app->created_at,
                'tarikh_kelulusan'       => $app->approval_at,
                'peralatan_asal'         => $app->peralatan_asal,
                'peralatan_asal_name'    => $asal[$app->peralatan_asal] ?? null,
                'peralatan_ditukar'      => $app->peralatan_ditukar,
                'peralatan_ditukar_name' => $ditukar[$app->peralatan_ditukar] ?? null,
                // add other fields as needed
            ];
        });

        $result = $result->toArray();

        return view('app.pptpu.cetak_kad', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'vesselSpec' => $vesselSpec,
            'profileUser' => $profileUser,
            'qrImage' => $qrPublic
        ]);
    }

    public function pembayaranList()
    {

        $applications = DB::table('application_change_vessel_tool')
                ->where('deleted_at', null)
                ->whereIn('status_permohonan', [5,14])
                ->get();
       
        // 2. Get related users, vessels, and code_masters
        $userIds   = $applications->pluck('user_id')->unique()->filter();
        $vesselIds = $applications->pluck('no_pendaftaran_vesel')->unique()->filter();
        $toolIds   = $applications->pluck('peralatan_ditukar')->unique()->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id'); // [id => name]

        $vessels = DB::table('vessels')
            ->whereIn('id', $vesselIds)
            ->get()
            ->keyBy('id'); // full vessel row

        $tools = DB::table('code_masters')
            ->whereIn('id', $toolIds)
            ->pluck('name', 'id');

        // 3. Merge manually in PHP
        $results = $applications->map(function ($app) use ($users, $vessels, $tools) {
        $vessel = $vessels->get($app->no_pendaftaran_vesel);

            return [
                'id'                    => $app->id,
                'user_id'               => $app->user_id,
                'user_name'             => $users[$app->user_id] ?? null,
                'no_pendaftaran_vesel'  => $app->no_pendaftaran_vesel,
                'vessel_no'             => $vessel->no_pendaftaran ?? null,
                'zon'                   => $vessel->zon ?? null,
                'peralatan_utama_name'  => $vessel ? DB::table('code_masters')->where('id', $vessel->peralatan_utama)->value('name') : null,
                'peralatan_name'        => $tools[$app->peralatan_ditukar] ?? null,
                'peralatan_asal'        => $app->peralatan_asal,
                'jenis_peralatan'       => $app->jenis_peralatan,
                'created_at'            => $app->created_at,
                'status_permohonan'     => $app->status_permohonan,
                'tarikh_kelulusan'      => $app->approval_at,
                'pegawai_semakan'       => $app->pegawai_semakan,
                'status_semakan_pegawai' => $app->status_semakan_pegawai,
                'no_rujukan'            => $app->no_rujukan,
                // add other fields from $app as needed
            ];
        });

        // Convert to array if needed
        $resultsArray = $results->toArray();

        return view('app.pptpu.tambah_butiran_pembayaran', [
            'applications' => $resultsArray
        ]);
    }

    public function tambahButiranPembayaran($id, $user_id)
    {
        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'users.username as nokp',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.license_end as tarikh_tamat_lesen_vesel',
                'vessels.negeri as negeri',
                'vessels.daerah as daerah',
                'vessels.pangkalan as pangkalan',
                'vessels.zon as zon',
                'cm.name as peralatan_utama_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST('" . $user_id . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.id', $id)
            ->first();

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.user_id', $user_id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->get()
            ->toArray();

        $getVesselTools = CodeMaster::select('id', 'name')->where('is_active', 1)->where('type', 'peralatan')->get()->toArray();

        $no_pendaftaran_vesel = $applications ? $applications->no_pendaftaran_vesel : null;

        $historyApplication = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'cm_asal.name as peralatan_asal_name'
            )
            ->leftJoin('code_masters as cm_asal', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_asal COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm_asal.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', $user_id)
            ->where(DB::raw("application_change_vessel_tool.no_pendaftaran_vesel COLLATE utf8mb4_unicode_ci"), $no_pendaftaran_vesel)
            ->whereNull('application_change_vessel_tool.deleted_at')
            ->get();

        $engine = DB::table('enjin')
            ->where('no_pendaftaran', $applications->vessel_no)
            ->first();

        $approvalHistory = DB::table('application_change_vessel_tool_approval_log')
            ->select(
                'application_change_vessel_tool_approval_log.*',
                'users.name as pegawai_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool_approval_log.user_id_pegawai COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id COLLATE utf8mb4_unicode_ci')
                );
            })
            ->where('application_change_vessel_tool_approval_log.id_application', $id)
            ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
            ->get();

        

        $dataPembayaran = DB::table('application_change_vessel_tool_payment')
            ->where('id_application', $id)
            ->get();

        // 2️⃣ Collect all related peralatan_asal and peralatan_ditukar IDs
        $asalIds   = $historyApplication->pluck('peralatan_asal')->filter()->unique();
        $ditukarIds = $historyApplication->pluck('peralatan_ditukar')->filter()->unique();

        // 3️⃣ Fetch names from code_masters separately
        $asal = DB::table('code_masters')
            ->whereIn('id', $asalIds)
            ->pluck('name', 'id');

        $ditukar = DB::table('code_masters')
            ->whereIn('id', $ditukarIds)
            ->pluck('name', 'id');

        // 4️⃣ Merge all into a single array
        $result = $historyApplication->map(function ($app) use ($asal, $ditukar) {
            return [
                'id'                     => $app->id,
                'user_id'                => $app->user_id,
                'tarikh_permohonan'      => $app->created_at,
                'tarikh_kelulusan'       => $app->approval_at,
                'peralatan_asal'         => $app->peralatan_asal,
                'peralatan_asal_name'    => $asal[$app->peralatan_asal] ?? null,
                'peralatan_ditukar'      => $app->peralatan_ditukar,
                'peralatan_ditukar_name' => $ditukar[$app->peralatan_ditukar] ?? null,
                // add other fields as needed
            ];
        });

        $role = null;
        if (!empty($applications->user_id)) {
            $user = User::find($applications->user_id);
            if ($user) {
                $role = $user->roles()->pluck('name')->first();
            }
        }

        $result = $result->toArray();

        return view('app.pptpu.lihat_pembayaran', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'dataPembayaran' => $dataPembayaran,
            'role' => $role
        ]);
    }

    public function senaraiAtf()
    {

        
        // dd($id_pegawai);
        $applications = DB::table('application_change_vessel_tool')
            ->whereNull('deleted_at')
            ->whereIn('status_permohonan', [5, 14]) // lulus
            ->where('jenis_peralatan', 2) // jenis peralatan = moden
            
            ->get();

        // 2. Get related users, vessels, and code_masters
        $userIds   = $applications->pluck('user_id')->unique()->filter();
        $vesselIds = $applications->pluck('no_pendaftaran_vesel')->unique()->filter();
        $toolIds   = $applications->pluck('peralatan_ditukar')->unique()->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id'); // [id => name]

        $vessels = DB::table('vessels')
            ->whereIn('id', $vesselIds)
            ->get()
            ->keyBy('id'); // full vessel row

        $tools = DB::table('code_masters')
            ->whereIn('id', $toolIds)
            ->pluck('name', 'id');

        $atf = DB::table('application_atf')
            ->whereIn('vessel_id', $applications->pluck('no_pendaftaran_vesel'))
            ->first();

        // 3. Merge manually in PHP
        $results = $applications->map(function ($app) use ($users, $vessels, $tools) {
        $vessel = $vessels->get($app->no_pendaftaran_vesel);

            return [
                'id'                    => $app->id,
                'user_id'               => $app->user_id,
                'user_name'             => $users[$app->user_id] ?? null,
                'no_pendaftaran_vesel'  => $app->no_pendaftaran_vesel,
                'vessel_no'             => $vessel->no_pendaftaran ?? null,
                'zon'                   => $vessel->zon ?? null,
                'peralatan_utama_name'  => $vessel ? DB::table('code_masters')->where('id', $vessel->peralatan_utama)->value('name') : null,
                'peralatan_name'        => $tools[$app->peralatan_ditukar] ?? null,
                'peralatan_asal'        => $app->peralatan_asal,
                'jenis_peralatan'       => $app->jenis_peralatan,
                'created_at'            => $app->created_at,
                'status_permohonan'     => $app->status_permohonan,
                'tarikh_kelulusan'      => $app->approval_at,
                'rayuan_at'             => $app->rayuan_at,
                'pegawai_semakan'       => $app->pegawai_semakan,
                'status_semakan_pegawai' => $app->status_semakan_pegawai,
                'no_rujukan'            => $app->no_rujukan,
                // add other fields from $app as needed
            ];
        });

        // Convert to array if needed
        $resultsArray = $results->toArray();
        
        return view('app.pptpu.list_atf', [
            'applications' => $resultsArray,
            'atf' => $atf
        ]);
    }

    public function atf()
    {
        return view('app.pptpu.atf', [
            'logo' => asset('images/gov_logo.png'),
            'name' => 'Ahmad bin Ali',
            'ic' => '900101-01-1234',
            'address' => 'Kampung Nelayan, Kuala Kedah',
            'date' => now()->format('d F Y'),
            'officer' => 'Encik Mahmud',
            'position' => 'Pegawai Perikanan'
        ]);
    }

    public function cetakAtf()
    {
        $id_pegawai = null;
        if(auth()->user()->hasRole('FAT (HQ)')) {
            $id_pegawai = 9;
        } 
        // dd($id_pegawai);
        $applications = DB::table('application_change_vessel_tool')
            ->whereNull('deleted_at')
            ->whereIn('status_permohonan', [5, 14]) // lulus
            ->where('jenis_peralatan', 2) // jenis peralatan = moden
            ->where('pegawai_semakan', $id_pegawai)
            ->get();
            

        // 2. Get related users, vessels, and code_masters
        $userIds   = $applications->pluck('user_id')->unique()->filter();
        $vesselIds = $applications->pluck('no_pendaftaran_vesel')->unique()->filter();
        $toolIds   = $applications->pluck('peralatan_ditukar')->unique()->filter();

        $users = DB::table('users')
            ->whereIn('id', $userIds)
            ->pluck('name', 'id'); // [id => name]

        $vessels = DB::table('vessels')
            ->whereIn('id', $vesselIds)
            ->get()
            ->keyBy('id'); // full vessel row

        $tools = DB::table('code_masters')
            ->whereIn('id', $toolIds)
            ->pluck('name', 'id');

        $atf = DB::table('application_atf')
            ->whereIn('vessel_id', $applications->pluck('no_pendaftaran_vesel'))
            ->first();

        // 3. Merge manually in PHP
        $results = $applications->map(function ($app) use ($users, $vessels, $tools) {
        $vessel = $vessels->get($app->no_pendaftaran_vesel);

            return [
                'id'                    => $app->id,
                'user_id'               => $app->user_id,
                'user_name'             => $users[$app->user_id] ?? null,
                'no_pendaftaran_vesel'  => $app->no_pendaftaran_vesel,
                'vessel_no'             => $vessel->no_pendaftaran ?? null,
                'zon'                   => $vessel->zon ?? null,
                'peralatan_utama_name'  => $vessel ? DB::table('code_masters')->where('id', $vessel->peralatan_utama)->value('name') : null,
                'peralatan_name'        => $tools[$app->peralatan_ditukar] ?? null,
                'peralatan_asal'        => $app->peralatan_asal,
                'jenis_peralatan'       => $app->jenis_peralatan,
                'created_at'            => $app->created_at,
                'status_permohonan'     => $app->status_permohonan,
                'tarikh_kelulusan'      => $app->approval_at,
                'rayuan_at'             => $app->rayuan_at,
                'pegawai_semakan'       => $app->pegawai_semakan,
                'status_semakan_pegawai' => $app->status_semakan_pegawai,
                'no_rujukan'            => $app->no_rujukan,
                // add other fields from $app as needed
            ];
        });

        // Convert to array if needed
        $resultsArray = $results->toArray();
        
        return view('app.pptpu.list_atf', [
            'applications' => $resultsArray,
            'atf' => $atf
        ]);
    }

    public function tambahButiranPembayaranAtf($id, $user_id)
    {
        $applications = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'users.name as user_name',
                'users.username as nokp',
                'vessels.no_pendaftaran as vessel_no',
                'vessels.grt as grt',
                'vessels.license_end as tarikh_tamat_lesen_vesel',
                'vessels.negeri as negeri',
                'vessels.daerah as daerah',
                'vessels.pangkalan as pangkalan',
                'vessels.zon as zon',
                'cm.name as peralatan_utama_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.user_id collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('vessels', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool.no_pendaftaran_vesel collate utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('vessels.id collate utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('code_masters as cm', 'vessels.peralatan_utama', '=', 'cm.id')
            ->where('application_change_vessel_tool.user_id', DB::raw("CAST('" . $user_id . "' AS CHAR) collate utf8mb4_unicode_ci"))
            ->where('application_change_vessel_tool.no_pendaftaran_vesel', $id)
            ->where('jenis_peralatan', 2) // jenis peralatan = moden
            ->first();

        $getVessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
            ->where('vessels.user_id', $user_id)
            ->where('vessels.is_active', 1)
            ->orderBy('peralatan_utama_name', 'asc')
            ->get()
            ->toArray();

        $getVesselTools = CodeMaster::select('id', 'name')->where('is_active', 1)->where('type', 'peralatan')->get()->toArray();
        
        $no_pendaftaran_vesel = $applications ? $applications->no_pendaftaran_vesel : null;

        $historyApplication = DB::table('application_change_vessel_tool')
            ->select(
                'application_change_vessel_tool.*',
                'cm_asal.name as peralatan_asal_name'
            )
            ->leftJoin('code_masters as cm_asal', function ($join) {
                $join->on(DB::raw("application_change_vessel_tool.peralatan_asal COLLATE utf8mb4_unicode_ci"), '=', DB::raw("cm_asal.id COLLATE utf8mb4_unicode_ci"));
            })
            ->where('application_change_vessel_tool.user_id', $user_id)
            ->where(DB::raw("application_change_vessel_tool.no_pendaftaran_vesel COLLATE utf8mb4_unicode_ci"), $no_pendaftaran_vesel)
            ->whereNull('application_change_vessel_tool.deleted_at')
            ->get();

        $engine = DB::table('enjin')
            ->where('no_pendaftaran', $applications->no_pendaftaran_vesel)
            ->first();

        $vesselSpec = DB::table('inspections')
            ->select('inspections.*', 'lpi_vessels.*', 'lpi_engines.*')
            ->leftjoin('full_inspection_lpis', 'inspections.id', '=', 'full_inspection_lpis.inspection_id')
            ->leftjoin('lpi_vessels', 'full_inspection_lpis.id', '=', 'lpi_vessels.full_inspection_lpi_id')
            ->leftjoin('lpi_engines', 'full_inspection_lpis.id', '=', 'lpi_engines.full_inspection_lpi_id')
            ->where('inspections.vessel_id', $applications->no_pendaftaran_vesel)
            ->first();

        $atf = DB::table('application_atf')
            ->where('vessel_id', $id)
            ->first();

        $approvalHistory = DB::table('application_change_vessel_tool_approval_log')
            ->select(
                'application_change_vessel_tool_approval_log.*',
                'users.name as pegawai_name'
            )
            ->leftJoin('users', function($join) {
                $join->on(
                    DB::raw('application_change_vessel_tool_approval_log.user_id_pegawai COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('users.id COLLATE utf8mb4_unicode_ci')
                );
            })
            ->where('application_change_vessel_tool_approval_log.id_application', $id)
            ->orderBy('application_change_vessel_tool_approval_log.created_at', 'desc')
            ->get();

        $role = null;
        if (!empty($applications->user_id)) {
            $user = User::find($applications->user_id);
            if ($user) {
                $role = $user->roles()->pluck('name')->first();
            }
        }    

        // Group receipts with their items
        $appReceipts = DB::table('application_tpu_receipts')
            ->where('app_id', $applications->id)
            ->get();

        $receiptIds = $appReceipts->pluck('id')->filter();

        $receiptItems = collect();
        if ($receiptIds->isNotEmpty()) {
            $receiptItems = DB::table('application_tpu_receipt_items')
            ->whereIn('application_receipt_id', $receiptIds)
            ->get()
            ->groupBy('application_receipt_id');
        }

        $appPayment = $appReceipts->map(function ($r) use ($receiptItems) {
            $items = $receiptItems->get($r->id) ?? collect();

            return [
            'id' => $r->id,
            'app_id' => $r->app_id,
            'receipt_no' => $r->receipt_no,
            'receipt_date' => $r->receipt_date,
            'attachment_path' => $r->attachment_path,
            'total_amount' => $r->total_amount,
            'created_at' => $r->created_at,
            'updated_at' => $r->updated_at,
            'items' => $items->map(function ($it) {
                return [
                'id' => $it->id,
                'description' => $it->description,
                'amount' => $it->amount,
                'created_at' => $it->created_at,
                'updated_at' => $it->updated_at,
                ];
            })->values()->toArray(),
            ];
        })->toArray();

        // 2️⃣ Collect all related peralatan_asal and peralatan_ditukar IDs
        $asalIds   = $historyApplication->pluck('peralatan_asal')->filter()->unique();
        $ditukarIds = $historyApplication->pluck('peralatan_ditukar')->filter()->unique();

        // 3️⃣ Fetch names from code_masters separately
        $asal = DB::table('code_masters')
            ->whereIn('id', $asalIds)
            ->pluck('name', 'id');

        $ditukar = DB::table('code_masters')
            ->whereIn('id', $ditukarIds)
            ->pluck('name', 'id');

        // 4️⃣ Merge all into a single array
        $result = $historyApplication->map(function ($app) use ($asal, $ditukar) {
            return [
                'id'                     => $app->id,
                'user_id'                => $app->user_id,
                'tarikh_permohonan'      => $app->created_at,
                'tarikh_kelulusan'       => $app->approval_at,
                'peralatan_asal'         => $app->peralatan_asal,
                'peralatan_asal_name'    => $asal[$app->peralatan_asal] ?? null,
                'peralatan_ditukar'      => $app->peralatan_ditukar,
                'peralatan_ditukar_name' => $ditukar[$app->peralatan_ditukar] ?? null,
                // add other fields as needed
            ];
        });

        $result = $result->toArray();

        return view('app.pptpu.lihat_pembayaran_atf', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'vesselSpec' => $vesselSpec,
            'atf' => $atf,
            'dataPembayaran' => $appPayment,
            'role' => $role
        ]);
    }

    public function pembayaran_submit(Request $request)
    {
       
        $dd = json_decode($request['paymentRows'], true);

        $application = Pptpu::find($request['application_id']);
        if (!$application) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }

        foreach ($dd as $receipt) {
            $fields = $receipt['fields'];
            $items  = $receipt['items'];

            // Find receipt index (0, 1, 2...)
            $index = null;
            foreach ($fields as $key => $val) {
                if (preg_match('/receipt\[(\d+)\]\[no\]/', $key, $m)) {
                    $index = $m[1];
                    break;
                }
            }

            if ($index === null) continue;

            // ✅ Check if file exists for this index
            if ($request->hasFile("receipt.$index.file")) {
                $file = $request->file("receipt.$index.file");

                if ($file->isValid()) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('receipts', $fileName, 'public');
                    //$filePath = $file->move(public_path('receipts'), $fileName);
            
                }
            } else {
                echo "No file uploaded for receipt[$index].<br>";
            }

            // Insert into receipts table
            $receiptId = DB::table('application_tpu_receipts')->insertGetId([
                'app_id'        => $fields['id_application'],
                'receipt_no'    => $fields["receipt[$index][no]"] ?? null,
                'receipt_date'  => $fields["receipt[$index][date]"] ?? null,
                'attachment_path' => $fileName ?? null,
                'total_amount'  => $fields["receipt[$index][total]"] ?? null,
                'type'          => $type ?? null,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            // Insert items
            foreach ($items as $item) {
                DB::table('application_tpu_receipt_items')->insert([
                    'application_receipt_id'  => $receiptId,
                    'description' => $item['desc'] ?? '',
                    'amount'      => $item['amount'] ?? 0,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }

        if(auth()->user()->hasRole('FA (D)')) {
           $log_id_pegawai =  1;
           $status_semakan_pegawai = 1;
            DB::table('application_change_vessel_tool')
            ->where('id', $request['application_id'])
            ->update(['pegawai_semakan' => 2]);
        }

        if(auth()->user()->hasRole('FAT (HQ)')) {
              $log_id_pegawai =  16;
              $status_semakan_pegawai = 1;
        } 

        // Log the review action
        ApplicationChangeVesselToolApprovalLog::create([
            'id_application' => $request['application_id'],
            'user_id_pegawai' => $request['user_id_pegawai'],
            'ulasan_pegawai_penggesahan' => 'Data pembayaran telah direkodkan.',
            'status_semakan_pegawai' => $status_semakan_pegawai,
            'id_log_pegawai' => $log_id_pegawai,
            'created_by' => auth()->id(),
        ]);
        
        // echo "Pembayaran berjaya disimpan.";
        return response()->json([
            'status' => 'success',
            'message' => 'Butiran pembayaran telah berjaya disimpan.'
        ]);
    }

    public function pembayaran_submit_atf(Request $request)
    {
        $rules = [
            'id_application' => 'required|numeric',
            'no_resit' => 'required|string|max:255',
            'jumlah_bayaran' => 'required|numeric',
            'bukti_bayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'item_bayaran' => 'required|string|max:255',
        ];

        $validated = $request->validate($rules);

        $application = Pptpu::find($validated['id_application']);

        if (!$application) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }
        $filePath = "";
        // Handle file upload
 
        if ($request->hasFile('bukti_bayaran')) {
            $file = $request->file('bukti_bayaran');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('receipts', $fileName, 'public');
            //$filePath = $file->move(public_path('receipts'), $fileName);
            // store data bayaran 
            $bayaran = new ApplicationChangeVesselToolPaymentAtf();
            $bayaran->id_application = $validated['id_application'];
            $bayaran->no_resit = $validated['no_resit'];
            $bayaran->jumlah = $validated['jumlah_bayaran'];
            $bayaran->bukti_bayaran = $fileName;
            $bayaran->butiran = $validated['item_bayaran'];
            $bayaran->created_by = auth()->id();
            $bayaran->save();

            // if(auth()->user()->hasRole('FA (D)')) {
            //     $application = Pptpu::find($validated['id_application']);
            //     $application->pegawai_semakan = 2;
            //     $application->save();
            // } 
        }
        
        // echo "Pembayaran berjaya disimpan.";
        return response()->json([
            'status' => 'success',
            'message' => 'Butiran pembayaran telah berjaya disimpan.'
        ]);
    }

    public function checkPinApp(Request $request)
    {
        $rules = [
            'no_pin' => 'required|string|max:4|min:4',
        ];

        $validated = $request->validate($rules);

        $application = Pptpu::where('no_pin', $validated['no_pin'])
            ->first();

        if ($application) {
            return response()->json([
                'status' => 'success',
                'message' => 'PIN adalah sah.',
                'data' => $application
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'PIN tidak sah.'
            ], 400);
        }
    }

    public function serahSsdLama(Request $request)
    {
        $rules = [
            'id_application'      => 'required|exists:application_change_vessel_tool,id',
            'no_ssd_kpn_lama'     => 'required|string|max:255',
            'no_ssd_geran_lama'   => 'required|string|max:255',
        ];

        $validated = $request->validate($rules);

        $ssd = SsdLamaBaru::create($validated);

        if ($ssd) {
            return response()->json([
                'status' => 'success',
                'message' => 'Butiran SSD Lama telah berjaya disimpan.',
                'data' => $ssd
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Butiran SSD Lama tidak berjaya disimpan.'
            ], 500);
        }

    }

    public function ssdBaru(Request $request)
    {
        $rules = [
            'id_application'      => 'required|exists:application_change_vessel_tool,id',
            'no_ssd_baru'     => 'required|string|max:255',
            'no_ssd_lama'     => 'required|string|max:255',
        ];

        $validated = $request->validate($rules);

        $ssd = new SsdLamaBaru();
        $ssd->id_application = $validated['id_application'];
        $ssd->no_ssd_baru = $validated['no_ssd_baru'];
        $ssd->no_ssd_kpn_lama = $validated['no_ssd_lama'];
        $ssd->status_ambil = 1; // 1 = sudah ambil ssd baru
        $ssd->save();

        if ($ssd) {
            return response()->json([
                'status' => 'success',
                'message' => 'Butiran SSD Baru telah berjaya disimpan.',
                'data' => $ssd
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Butiran SSD Lama tidak berjaya disimpan.'
            ], 500);
        }

        ApplicationChangeVesselToolApprovalLog::create([
            'id_application' => $validated['id_application'],
            'user_id_pegawai' => auth()->id(),
            'ulasan_pegawai_penggesahan' => 'Butiran SSD Baru telah disimpan.',
            'status_semakan_pegawai' => 1,
            'id_log_pegawai' => 2,
            'created_by' => auth()->id(),
        ]);

    }

    public function rayuanForm()
    {
        return view('app.pptpu.rayuan_form');
    }

    public function generatePinNo()
    {

        $pin = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        $checkPIn = Pptpu::where('no_pin', $pin)
            ->first();

        if ($checkPIn) {
            $latestPin = $pin+1;
        } else {
             $latestPin = $pin;
        }

        return $latestPin;
    }

    //sample pelarasan

    public function form_sample()
    {
        return view('app.pptpu.sample');
    }
}