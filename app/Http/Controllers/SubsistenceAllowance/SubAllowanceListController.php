<?php

namespace App\Http\Controllers\SubsistenceAllowance;
use Illuminate\Http\Request;


use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\SubsistenceAllowance\SubsistenceDocuments;
use App\Models\SubsistenceAllowance\SubsistenceAuditLogStatus;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use App\Models\CodeMaster;
use App\Models\Helper;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use Illuminate\Support\Facades\Auth;

class SubAllowanceListController extends Controller
{
    public function index(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $subApplication = SubApplication::whereIn('type_registration', ['Baru', 'Rayuan'])
        ->where('entity_id',$user->entity_id)
        ->whereIn('sub_application_status', ['Permohonan Dihantar','Permohonan Dihantar Semula','Permohonan Disemak KDP (TIDAK LENGKAP)'])
        ->sortable();

        return view('app.subsistence_allowance.listapp.index', [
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

        return view('app.subsistence_allowance.listapp.show', [
            'subApplication' => $subApplication,
            'docs' => $docs,
            'logs' => $logs,
            'landings' => $landings,
            //------------start logs----------------
            'logs' => $logs,
            'redStatusIds' => $redStatusIds,
            'orangeStatusIds' => $orangeStatusIds,
            // 'savedLog' => $savedLog,
            //-------------end logs----------------
        ]);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
            $subApplication= SubApplication::where('id',  $request->application_id)->first();

            if($request->dokumen == "lengkap"){
                $subApplication->status_checked = 'Permohonan Disemak (LENGKAP)';
                $subApplication->checked_remarks = $request->ulasan ?? '';
                $subApplication->checked_by = Auth::user()->id;
                $subApplication->sub_application_status = 'Permohonan Disemak (LENGKAP)';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $request->application_id;
                $subAuditLog->status = 'Permohonan Disemak (LENGKAP)';
                $subAuditLog->remark = $request->ulasan ?? '';
                $subAuditLog->created_by = Auth::user()->id;
                $subAuditLog->save();
            }
            else if($request->dokumen == "tidak_lengkap"){
                $subApplication->status_checked = 'Permohonan Disemak (TIDAK LENGKAP)';
                $subApplication->checked_remarks = $request->ulasan ?? '';
                $subApplication->checked_by = Auth::user()->id;
                $subApplication->sub_application_status = 'Permohonan Disemak (TIDAK LENGKAP)';

                //save in log audit status
                $subAuditLog = new SubsistenceAuditLogStatus;
                $subAuditLog->subsistence_application_id =  $request->application_id;
                $subAuditLog->status = 'Permohonan Disemak (TIDAK LENGKAP)';
                $subAuditLog->remark = $request->ulasan ?? '';
                $subAuditLog->created_by = Auth::user()->id;
                $subAuditLog->save();
            }

            $subApplication->save(); // This will insert a new record

            return redirect()->route('subsistence-allowance.list-application.index')->with('alert', 'Permohonan Berjaya Dihantar !!');
        }catch(Exception $e){
            return  redirect()->back()->with('alert', 'Maklumat Gagal Dihantar !!');
        }
    }
}
