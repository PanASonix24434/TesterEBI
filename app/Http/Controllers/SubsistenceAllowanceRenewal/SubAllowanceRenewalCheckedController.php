<?php

namespace App\Http\Controllers\SubsistenceAllowanceRenewal;
use Illuminate\Http\Request;

use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\SubsistenceAllowance\SubsistenceDocuments;
use App\Models\SubsistenceAllowance\SubsistenceAuditLogStatus;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\Helper;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SubAllowanceRenewalCheckedController extends Controller
{
    public function index(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $subApplication = SubApplication::whereIn('sub_application_status', ['PERMOHONAN DISEMAK (LENGKAP)'])
        ->whereIn('type_registration', ['Renew', 'Rayuan Pembaharuan'])
        ->where('entity_id',$user->entity_id)
        ->sortable();

        return view('app.subsistence_allowance_renewal.listcheck.index', [
            'q' => '',
            'subApplication' => $request->has('sort') ? $subApplication->paginate(10) : $subApplication->orderBy('created_at')->paginate(10),
		]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $helper = new Helper();
        $subApplication = SubApplication::where('id', $id)->first();
        $docs = SubsistenceDocuments::where('subsistence_application_id', $id)->get();
        $logs = SubsistenceAuditLogStatus::where('subsistence_application_id', $id)->orderBy('created_at', 'asc')->get();

        $approvedId = $helper->getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');
        $landings = LandingDeclarationMonthly::where('user_id',$subApplication->user_id)->where('landing_status_id',$approvedId)->orderBy('year','desc')->orderBy('month','desc')->get();

        return view('app.subsistence_allowance_renewal.listcheck.show', [
            'subApplication' => $subApplication,
            'docs' => $docs,
            'logs' => $logs,
            'landings' => $landings,
            'states' => $helper->getCodeMastersByType('state'),
            'bank' => $helper->getCodeMastersByType('bank'),
		]);
    }

    public function store(Request $request)
    {
        $helper = new Helper();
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
        return redirect()->route('subsistence-allowance-renewal.supported-renewal.index')->with('alert', 'Permohonan berjaya dihantar!');

    }
}
