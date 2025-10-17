<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pptpu;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\ApplicationChangeVesselToolPayment;
use App\Models\ApplicationChangeVesselToolApprovalLog;
use App\Models\SsdLamaBaru;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Mail\ApplicationStatusMail;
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

        return view('app.pptpu.review', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'vesselSpec' => $vesselSpec
        ]);
    }

    function review_submit(Request $request)
    {
        return $this->addApplicationReview($request);
    }

    function addApplicationReview($request)
    {
        $status_permohonan = null;
        $idPegawai = null;
        $no_pin = null;
        $rules = [
            'id_application' => 'required|exists:application_change_vessel_tool,id',
            'user_id_pegawai' => 'required|exists:users,id',
            'ulasan_pegawai_penggesahan' => 'required|string|max:255',
            'pegawai_semakan' => 'sometimes|integer',
            'status_semakan_pegawai' => 'required|integer',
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
        }
        if(auth()->user()->hasRole('KDP')) {

            if($request['status_semakan_pegawai'] == 2 || $request['status_semakan_pegawai'] == 4) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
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
            
        }
        if(auth()->user()->hasRole('PPW')) {
            if($request['status_semakan_pegawai'] == 2 || $request['status_semakan_pegawai'] == 4) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 2;
            }
            else {
                $idPegawai = 4;
                $status_permohonan = 1; // status permohonan = 1
            }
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
        }
        if(auth()->user()->hasRole('KC (N)')) {
            if($request['status_semakan_pegawai'] == 2 || $request['status_semakan_pegawai'] == 4) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 4;
            }
            else {
                $idPegawai = 6;
                $status_permohonan = 1; // status permohonan = 1
            }
        }
        if(auth()->user()->hasRole('PPN')) {
            if($request['status_semakan_pegawai'] == 2) {
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
                $idPegawai = 5;
            }
            else {
                if($request['status_semakan_pegawai'] == 5 && $request['vesel_grt'] <= 40 && $request['jenis_peralatan'] != 2) {
                $status_permohonan = 5; // status permohonan = 5 lulus
                $idPegawai = 6; // stay at PPN 
                $no_pin = $this->generatePInNo();
                }
                if($request['status_semakan_pegawai'] == 1 && $request['vesel_grt'] > 40 && $request['jenis_peralatan'] != 2) {
                    $idPegawai = 8; // sent to PL/PPPLD/PT (HQ) 
                    $status_permohonan = 1;
                }
                if($request['status_semakan_pegawai'] == 1 && $request['jenis_peralatan'] == 2) {
                    $idPegawai = 8; // sent to PL/PPPLD/PT (HQ)
                    $status_permohonan = 1;
                }
                if($request['status_semakan_pegawai'] == 2 && $request['jenis_peralatan'] == 2) {
                    $idPegawai = 5;
                    $status_permohonan = 2;
                }
                
            }
            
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
        }
        if(auth()->user()->hasRole('PT (HQ)')) {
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
                $no_pin = $this->generatePInNo();
                // then mail status kelulusan and no_pin to user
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
                $idPegawai = 9; // sent to PL/PPPLD/PT (HQ) 
                $status_permohonan = 2; // status permohonan = 2 tidak lengkap
            }
        }

        $validated = $request->validate($rules);

        $application = Pptpu::find($validated['id_application']);

        if (!$application) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }

        $application->pegawai_semakan = $idPegawai;
        $application->status_semakan_pegawai = $validated['status_semakan_pegawai'];
        if(isset($status_permohonan)) {
            $application->status_permohonan = $status_permohonan;
        }
        if(isset($request['jenis_peralatan']) != 2) {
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
                Mail::to($emailApplication)->send(new ApplicationStatusMail($data));
            }
        }

        if (!$application) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permohonan tidak dijumpai.'
            ], 404);
        }
        
        // Log the review action
        ApplicationChangeVesselToolApprovalLog::create([
            'id_application' => $validated['id_application'],
            'user_id_pegawai' => $validated['user_id_pegawai'],
            'ulasan_pegawai_penggesahan' => $validated['ulasan_pegawai_penggesahan'],
            'status_semakan_pegawai' => $validated['status_semakan_pegawai'],
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Semakan permohonan telah berjaya disimpan.'
        ]);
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

    function rayuan_submit(Request $request)
    {
        pptpu::where('id', $request->id)->update([
            'status_permohonan' => 13,
            'pegawai_semakan' => 8,
            'rayuan_at' => now()
        ]);
        
        ApplicationChangeVesselToolApprovalLog::create([
            'id_application' => $request->id,
            'user_id_pegawai' => 'Pemohon',
            'ulasan_pegawai_penggesahan' => 'Rayuan oleh pemohon',
            'status_semakan_pegawai' => 0,
            'created_by' => auth()->id(),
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

    // function vesselTools(Request $request)
    function vesselTools($vessel_id)
    {

        // $vessel_id = $request->query('id');


        // dd($vessel_id);

        $vessel = Vessel::select('vessels.id','vessels.no_pendaftaran','vessels.peralatan_utama', 'code_masters.name as peralatan_utama_name')
            ->leftJoin('code_masters', 'vessels.peralatan_utama', '=', 'code_masters.id')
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
                    'id' => $vessel->id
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

        $tradisi = ['BUBU','RAWAI','PUKAT HANYUT'];
        $moden = ['PUKAT TUNDA','PUKAT JERUT'];

        if($validated['jenis_peralatan'] == 'Tradisi'){
            $validated['jenis_peralatan'] = 1;
        } else if($validated['jenis_peralatan'] == 'Moden'){
            $validated['jenis_peralatan'] = 2;
        } else {
            $validated['jenis_peralatan'] = null;
        }

        if(isset($request['sent'])) {
            $validated['pegawai_semakan'] = 1; // FA (D)
            $validated['status_permohonan'] = 1; // status permohonan = 1 dihantar ke FA_D
        }

        $pptpu = Pptpu::create($validated);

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
                'ssd_lama_baru.no_ssd_kpn_lama'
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
            ->leftJoin('ssd_lama_baru', 'application_change_vessel_tool.id', '=', 'ssd_lama_baru.id_application')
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

        $appPayment = DB::table('application_change_vessel_tool_payment')
            ->where('application_change_vessel_tool_payment.id_application', $id)
            ->get()->toArray();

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

        $ssd_lama_baru = DB::table('ssd_lama_baru')
            ->where('ssd_lama_baru.id_application', $id)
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
            'ssd_lama_baru' => $ssd_lama_baru
        ]);
    }

    public function cetakKad($id)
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
            'profileUser' => $profileUser
        ]);
    }

    public function pembayaranList()
    {

        $applications = DB::table('application_change_vessel_tool')
                ->where('deleted_at', null)
                ->whereIn('status_permohonan', [5,15]) // lulus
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

        $result = $result->toArray();

        return view('app.pptpu.lihat_pembayaran', [
            'applications' => $applications,
            'vessels' => $getVessel,
            'vessel_tools' => $getVesselTools,
            'historyApplication' => $result,
            'engine' => $engine,
            'approvalHistory' => $approvalHistory,
            'dataPembayaran' => $dataPembayaran
        ]);
    }

    public function pembayaran_submit(Request $request)
    {
        $rules = [
            'id_application' => 'required|exists:application_change_vessel_tool,id',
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
            // $filePath = $file->storeAs('receipts', $fileName, 'public');
            $filePath = $file->move(public_path('receipts'), $fileName);
            // store data bayaran 
            $bayaran = new ApplicationChangeVesselToolPayment();
            $bayaran->id_application = $validated['id_application'];
            $bayaran->no_resit = $validated['no_resit'];
            $bayaran->jumlah = $validated['jumlah_bayaran'];
            $bayaran->bukti_bayaran = $fileName;
            $bayaran->butiran = $validated['item_bayaran'];
            $bayaran->created_by = auth()->id();
            $bayaran->save();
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

    }

    public function generatePInNo()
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

}