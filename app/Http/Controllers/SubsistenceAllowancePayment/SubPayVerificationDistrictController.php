<?php

namespace App\Http\Controllers\SubsistenceAllowancePayment;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\ElaunSaraHidupNelayanDarat\ElaunSaraHidupNd;
use App\Models\ElaunSaraHidupNelayanDarat\EshndBankAccChange;
use App\Models\ElaunSaraHidupNelayanDarat\EshndBankChangeDoc;
use App\Models\Entity;
use App\Models\Helper;
use App\Models\LandingDeclaration\EshndPaymentLog;
use App\Models\LandingDeclaration\LandingDeclarationMonthly;
use App\Models\Systems\AuditLog;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubPayVerificationDistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $helper = new Helper();
        $user = User::find(Auth::id());

        $landings = LandingDeclarationMonthly::leftJoin('users','landing_declaration_monthlies.user_id','users.id')
        ->join('eshnd_bank_acc_changes','eshnd_bank_acc_changes.id','landing_declaration_monthlies.eshnd_bank_acc_change_id')
        ->where('landing_declaration_monthlies.payment_status','Akaun Telah Dikemaskini')
        ->where('landing_declaration_monthlies.entity_id',$user->entity_id)
        ->select('landing_declaration_monthlies.id','users.id as user_id','users.name','users.username','year','month','landing_declaration_monthlies.payment_status')->sortable();

        return view('app.subsistence_allowance_payment.verificationdistrict.index',  [
            'app' => $request->has('sort') ? $landings->paginate(10) : $landings->orderBy('landing_declaration_monthlies.updated_at','desc')->paginate(10),
        ]);
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function show(Request $request,$id)
    {
        $helper = new Helper();

        $monthly = LandingDeclarationMonthly::find($id);
        $bankAccChange = EshndBankAccChange::find($monthly->eshnd_bank_acc_change_id);
        $docs = EshndBankChangeDoc::where('eshnd_bank_acc_changes_id',$bankAccChange->id)->get();

        $applicant = User::find($monthly->user_id);
        $entity = Entity::find($monthly->entity_id);
        return view('app.subsistence_allowance_payment.verificationdistrict.show', [
            'id' => $id,
            'applicant' => $applicant,
            'entity' => $entity,
            'monthly' => $monthly,
            'bankAccChange' => $bankAccChange,
            'docs' => $docs,
            'bank' => $helper->getCodeMastersByType('bank'),
            'states' => $helper->getCodeMastersByType('state'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        DB::beginTransaction();

        try {
            $helper = new Helper();

            $monthly = LandingDeclarationMonthly::find($id);
            $bankAccChange = EshndBankAccChange::find($monthly->eshnd_bank_acc_change_id);
            
            if($request->applicationStatus == 'valid'){
                $monthly->payment_status = 'Dalam Proses';
                $monthly->used_in_payment = null;
                $monthly->sub_pay_payee_id = null;
            }
            else if($request->applicationStatus == 'notvalid'){
                $monthly->payment_status = 'Perlu Kemaskini Akaun';
            }
            $monthly->updated_by = Auth::id();
            $monthly->save();

            $statusId = CodeMaster::where('type','eshnd_payment_status')->where('name_ms','PENGESAHAN DAERAH')->first()->id;
            // dd($statusId);
            $eshndLog = new EshndPaymentLog();
            $eshndLog->landing_declaration_monthly_id = $monthly->id;
            if($request->applicationStatus == 'valid'){
                $eshndLog->payment_status_id = $statusId;
                $eshndLog->action = 'Sah';
            }
            else if($request->applicationStatus == 'notvalid'){
                $eshndLog->payment_status_id = $statusId;
                $eshndLog->action = 'Tidak Sah';
            }
            $eshndLog->remark = $request->remark;
            $eshndLog->created_by = Auth::id();
            $eshndLog->updated_by = Auth::id();
            $eshndLog->save();
            
            if($request->applicationStatus == 'valid'){
                $eshnd = ElaunSaraHidupNd::where('user_id',$monthly->user_id)->first();
                $eshnd->bank_id = $bankAccChange->new_bank_id;
                $eshnd->state_bank_id = $bankAccChange->new_bank_state_id;
                $eshnd->no_account = $bankAccChange->new_no_account;

                $eshnd->bank2_id = $bankAccChange->new_bank2_id ;
                $eshnd->bank2_state_id = $bankAccChange->new_bank2_state_id ;
                $eshnd->bank2_no = $bankAccChange->new_no_account2;
                $eshnd->bank2_owner_ic = $bankAccChange->new_bank2_owner_ic;
                $eshnd->bank2_owner_name = $bankAccChange->new_bank2_owner_name;
                $eshnd->bank2_owner_relation = $bankAccChange->new_bank2_owner_relation;

                $eshnd->bank_in_used = $bankAccChange->bank_will_be_used;

                $eshnd->updated_by = Auth::id();
                $eshnd->save();
            }

            $audit_details = json_encode([
                'monthly_id' => $id,
                'payment_status' => $monthly->payment_status,
            ]);
            $auditLog = new AuditLog();
            $auditLog->log('esh03PengesahanDaerah', 'update', $audit_details);
            DB::commit();

            return redirect()->route('subsistenceallowancepayment.verificationdistrict.index')->with('alert', 'Maklumat berjaya dihantar !!');
        }
        catch (Exception $e) {
            DB::rollback();
            $audit_details = json_encode([
                'applicationStatus' => $request->applicationStatus,
            ]);

            $auditLog = new AuditLog();
            $auditLog->log('esh03PengesahanDaerah', 'update', $audit_details, $e->getMessage());

            return redirect()->back()->with('alert', 'Maklumat gagal dihantar !!');
        }
    }
}
