<?php

namespace App\Http\Controllers\SubsistenceAllowanceRenewal;
use Illuminate\Http\Request;


use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\SubsistenceAllowance\SubsistenceDocuments;
use App\Models\SubsistenceAllowance\SubsistenceAuditLogStatus;

use App\Http\Controllers\Controller;
use App\Models\Helper;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SubAllowanceRenewalListController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $subApplication = SubApplication::wherein('type_registration', ['Renew', 'Rayuan Pembaharuan'])
        ->whereIn('sub_application_status', ['Permohonan Dihantar','Permohonan Dihantar Semula','Permohonan Disemak KDP (TIDAK LENGKAP)'])
        ->where('entity_id',$user->entity_id)
        ->sortable();
        
        return view('app.subsistence_allowance_renewal.listapp.index', [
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

        return view('app.subsistence_allowance_renewal.listapp.show', [
            'subApplication' => $subApplication,
            'docs' => $docs,
            'logs' => $logs,
            'landings' => $landings,
            'states' => $helper->getCodeMastersByType('state'),
            'bank' => $helper->getCodeMastersByType('bank'),
		]);
    }

    public function detailswork($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.listapp.editwork', [
			'subApplication' => $subApplication,
		]);
    }

    public function detailsdependent($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.listapp.editdependent', [
			'subApplication' => $subApplication,
		]);
    }

    public function detailseducation($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        return view('app.subsistence_allowance_renewal.listapp.editeducation', [
			'subApplication' => $subApplication,
		]);
    }

    public function detailsdoc($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        $doc = SubsistenceDocuments::where('subsistence_application_id', $id)->get();

        return view('app.subsistence_allowance_renewal.listapp.editdoc', [
			'subApplication' => $subApplication,
            'doc' => $doc,
		]);
    }

    public function detailsStatus($id)
    {
        $subApplication = SubApplication::where('id', $id)->first();

        $subAuditLog = SubsistenceAuditLogStatus::where('subsistence_application_id', $id)->orderBy('created_at', 'asc')->get();

        return view('app.subsistence_allowance_renewal.listapp.editstatus', [
            'subApplication' => $subApplication,
            'subAuditLog' => $subAuditLog,

		]);
    }

    public function detailscheck($id)
    {
        $approvedId = Helper::getCodeMasterIdByTypeName('landing_status','DISAHKAN DAERAH');
        $subApplication = SubApplication::where('id', $id)->first();
        $applicant = User::where('username',$subApplication->icno)->first();
        $landings = LandingDeclarationMonthly::where('user_id',$applicant->id)->where('landing_status_id',$approvedId)->orderBy('year','desc')->orderBy('month','desc')->take(3)->get();

        return view('app.subsistence_allowance_renewal.listapp.editcheck', [
            'subApplication' => $subApplication,
            'landings' => $landings,

		]);
    }

    public function verifyDoc(Request $request)
    {
        // Find the document
        $document = SubsistenceDocuments::findOrFail($request->document_id);

        // Update the verification status
        $document->status = $request->status; // Either 'verified' or 'rejected'
        $document->verified_by = Auth::user()->id; // Save user who verified
        $document->verified_at = now(); // Save timestamp
        $document->save();

        // Redirect back with success message
        return back()->with('success', 'Status dokumen berjaya dikemaskini!');
    }




    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        // Find existing record by application_id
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

            // Redirect back with success message
        // return back()->with('success', 'Status dokumen berjaya dikemaskini!');
        return redirect()->route('subsistence-allowance-renewal.list-renewal.index')->with('alert', 'Permohonan berjaya dihantar!');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


}
