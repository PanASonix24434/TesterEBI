<?php

namespace App\Http\Controllers\SubsistenceAllowance;
use Illuminate\Http\Request;

use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\SubsistenceAllowance\SubsistenceDocuments;
use App\Models\SubsistenceAllowance\SubsistenceAuditLogStatus;

use App\Http\Controllers\Controller;
use Exception;
use App\Models\CodeMaster;
use App\Models\Helper;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SubAllowanceCheckedController extends Controller
{
    public function index(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $subApplication = SubApplication::whereIn('type_registration', ['Baru', 'Rayuan'])
        ->where('entity_id',$user->entity_id)
        ->where('sub_application_status', 'Permohonan Disemak (LENGKAP)')
        ->sortable();

        return view('app.subsistence_allowance.listcheck.index', [
            'subApplication' => $request->has('sort') ? $subApplication->paginate(10) : $subApplication->orderBy('created_at','desc')->paginate(10),
        ]);
    }

    public function show($id)
    {
        $helper = new Helper();
        $subApplication = SubApplication::where('id', $id)->first();
        $docs = SubsistenceDocuments::where('subsistence_application_id', $id)->get();
        $logs = SubsistenceAuditLogStatus::where('subsistence_application_id', $id)
        ->leftJoin('users', 'subsistence_audit_log_status.created_by', '=', 'users.id')
        ->select('subsistence_audit_log_status.*','users.name')
        ->orderBy('updated_at','ASC')->get();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');
        $landings = LandingDeclarationMonthly::where('user_id',$subApplication->user_id)->where('landing_status_id',$approvedId)->orderBy('year','desc')->orderBy('month','desc')->get();//->take(3)

        //----------------start statusIds--------------------
        $redStatusIds = CodeMaster::where('type','kru_application_status') //used at logs
        ->whereIn('name',[
            'TIDAK DISOKONG DAERAH',
            'TIDAK DISOKONG WILAYAH',
            'TIDAK DISOKONG NEGERI',
            'DITOLAK',
        ])->select('id')->get();
        $orangeStatusIds = CodeMaster::where('type','kru_application_status') //used at logs
        ->whereIn('name',[
            'TIDAK LENGKAP',
            'BAYARAN TIDAK DISAHKAN',
        ])->select('id')->get();
        //----------------end statusIds--------------------

        return view('app.subsistence_allowance.listcheck.show', [
            'subApplication' => $subApplication,
            'docs' => $docs,
            'logs' => $logs,
            'landings' => $landings,
            //------------start logs----------------
            'logs' => $logs,
            'redStatusIds' => $redStatusIds,
            'orangeStatusIds' => $orangeStatusIds,
            //-------------end logs----------------
        ]);
    }

    public function store(Request $request)
    {
        try{
            // Find existing record by application_id
            $subApplication= SubApplication::where('id',  $request->application_id)->first();

            if($request->dokumen == "disokong"){
                $subApplication->status_supported = 'Permohonan Disokong KDP';
                $subApplication->supported_remarks = $request->ulasan ?? '';
                $subApplication->supported_by = Auth::user()->id;
                $subApplication->sub_application_status = 'Permohonan Disokong KDP';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $request->application_id;
                $subAuditLog->status = 'Permohonan Disokong KDP';
                $subAuditLog->remark = $request->ulasan ?? '';
                $subAuditLog->created_by = Auth::user()->id;
                $subAuditLog->save();
            }
            else if($request->dokumen == "tidak_disokong"){
                $subApplication->status_supported = 'Permohonan Tidak Disokong KDP';
                $subApplication->supported_remarks = $request->ulasan ?? '';
                $subApplication->supported_by = Auth::user()->id;
                $subApplication->sub_application_status = 'Permohonan Tidak Disokong KDP';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $request->application_id;
                $subAuditLog->status = 'Permohonan Tidak Disokong KDP';
                $subAuditLog->remark = $request->ulasan ?? '';
                $subAuditLog->created_by = Auth::user()->id;
                $subAuditLog->save();
            }
            else if($request->dokumen == "tidak_lengkap"){
                $subApplication->status_supported = 'Permohonan Disemak KDP (TIDAK LENGKAP)';
                $subApplication->supported_remarks = $request->ulasan ?? '';
                $subApplication->supported_by = Auth::user()->id;
                $subApplication->sub_application_status = 'Permohonan Disemak KDP (TIDAK LENGKAP)';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $request->application_id;
                $subAuditLog->status = 'Permohonan Disemak KDP (TIDAK LENGKAP)';
                $subAuditLog->remark = $request->ulasan ?? '';
                $subAuditLog->created_by = Auth::user()->id;
                $subAuditLog->save();
            }
            $subApplication->save(); // This will insert a new record

            // Redirect back with success message
            return redirect()->route('subsistence-allowance.kdp-review.index')->with('alert', 'Permohonan Berjaya Dihantar !!');
        }catch(Exception $e){
            return  redirect()->back()->with('alert', 'Maklumat Gagal Dihantar !!');
        }
    }
}
